<?php
/**
 * MIAMI AQUA EXPERIENCE - Create Checkout API
 * Creates pending/confirmed bookings and initializes Stripe Checkout Sessions.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(['success' => false, 'error' => 'Method not allowed. Use POST.'], 405);
}

// Read JSON or POST body
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!is_array($data)) {
    $data = $_POST;
}

// 1. Validate Experience
$experienceKey = strtolower(trim($data['experience'] ?? ''));
if (!isset(EXPERIENCE_PRICING[$experienceKey])) {
    sendJsonResponse(['success' => false, 'error' => 'Please select a valid experience (E-Foil or Wake Surfing).'], 422);
}
$expConfig = EXPERIENCE_PRICING[$experienceKey];

// 2. Validate Participants Count
$participantsCount = filter_var($data['participants_count'] ?? 1, FILTER_VALIDATE_INT);
if ($participantsCount === false || $participantsCount < 1 || $participantsCount > 10) {
    sendJsonResponse(['success' => false, 'error' => 'Participants count must be between 1 and 10.'], 422);
}

// 3. Validate Participants Details
$participants = $data['participants'] ?? [];
if (!is_array($participants) || count($participants) !== $participantsCount) {
    sendJsonResponse(['success' => false, 'error' => 'Please provide details for all ' . $participantsCount . ' participants.'], 422);
}

$cleanParticipants = [];
foreach ($participants as $index => $p) {
    $num = $index + 1;
    $pName = trim($p['name'] ?? '');
    $pPhone = trim($p['phone'] ?? '');

    if (empty($pName) || strlen($pName) < 2) {
        sendJsonResponse(['success' => false, 'error' => "Participant #{$num} name is required (min 2 characters)."], 422);
    }
    if (empty($pPhone) || strlen($pPhone) < 6) {
        sendJsonResponse(['success' => false, 'error' => "Participant #{$num} phone number is required."], 422);
    }

    $cleanParticipants[] = [
        'num' => $num,
        'name' => htmlspecialchars($pName, ENT_QUOTES, 'UTF-8'),
        'phone' => htmlspecialchars($pPhone, ENT_QUOTES, 'UTF-8')
    ];
}

// 4. Validate Date and Time Slot
$bookingDate = trim($data['booking_date'] ?? '');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $bookingDate)) {
    sendJsonResponse(['success' => false, 'error' => 'Valid booking date (YYYY-MM-DD) is required.'], 422);
}

$dateTimestamp = strtotime($bookingDate);
$todayTimestamp = strtotime(date('Y-m-d'));
if ($dateTimestamp < $todayTimestamp) {
    sendJsonResponse(['success' => false, 'error' => 'Selected date cannot be in the past.'], 422);
}

$timeSlot = trim($data['time_slot'] ?? '');
if (!in_array($timeSlot, DAILY_TIME_SLOTS, true)) {
    sendJsonResponse(['success' => false, 'error' => 'Invalid time slot. Choose 9:30 AM, 12:30 PM, or 3:30 PM.'], 422);
}

// Check if today and slot is in the past
if ($dateTimestamp === $todayTimestamp) {
    $slotTime24 = date('H:i:s', strtotime($timeSlot));
    if ($slotTime24 <= date('H:i:s')) {
        sendJsonResponse(['success' => false, 'error' => 'This time slot has already passed for today.'], 422);
    }
}

// 5. Validate Primary Contact Info
$primaryName = trim($data['primary_name'] ?? '');
$primaryEmail = trim($data['primary_email'] ?? '');
$primaryPhone = trim($data['primary_phone'] ?? '');
$notes = trim($data['notes'] ?? '');
$isDemoCheckout = !empty($data['demo_checkout']) || !STRIPE_CONFIGURED;

if (empty($primaryName) || strlen($primaryName) < 2) {
    sendJsonResponse(['success' => false, 'error' => 'Primary contact name is required.'], 422);
}
if (!filter_var($primaryEmail, FILTER_VALIDATE_EMAIL)) {
    sendJsonResponse(['success' => false, 'error' => 'A valid primary email address is required.'], 422);
}
if (empty($primaryPhone) || strlen($primaryPhone) < 6) {
    sendJsonResponse(['success' => false, 'error' => 'Primary contact phone number is required.'], 422);
}

// Calculate Total Price
$pricePerPerson = $expConfig['price'];
$totalPrice = $pricePerPerson * $participantsCount;

try {
    $db = Database::getConnection();

    // 6. Double-booking check within transaction
    $db->beginTransaction();

    $checkStmt = $db->prepare("
        SELECT id, booking_ref, status, created_at 
        FROM bookings 
        WHERE booking_date = :bdate 
          AND time_slot = :slot 
          AND (status = 'confirmed' OR (status = 'pending' AND created_at >= :expire_time))
    ");

    $expireTime = date('Y-m-d H:i:s', strtotime('-' . PENDING_LOCK_MINUTES . ' minutes'));
    $checkStmt->execute([
        ':bdate' => $bookingDate,
        ':slot' => $timeSlot,
        ':expire_time' => $expireTime
    ]);

    $existing = $checkStmt->fetch();
    if ($existing) {
        $db->rollBack();
        sendJsonResponse([
            'success' => false,
            'error' => 'We are sorry, but this time slot (' . $timeSlot . ' on ' . $bookingDate . ') was just reserved or booked. Please pick another available slot.'
        ], 409);
    }

    // 7. Create Booking Record
    $bookingRef = generateBookingRef();
    $status = $isDemoCheckout ? 'confirmed' : 'pending';
    $paymentStatus = $isDemoCheckout ? 'test_paid' : 'unpaid';
    $paymentMethod = $isDemoCheckout ? 'demo_mode' : 'stripe';

    $insertStmt = $db->prepare("
        INSERT INTO bookings (
            booking_ref, experience_type, experience_title, duration_hours,
            price_per_person, participants_count, total_price,
            booking_date, time_slot,
            primary_name, primary_email, primary_phone, notes,
            status, payment_status, payment_method, created_at, updated_at
        ) VALUES (
            :ref, :exp_type, :exp_title, :duration,
            :price, :p_count, :total,
            :b_date, :t_slot,
            :p_name, :p_email, :p_phone, :notes,
            :status, :pay_status, :pay_method, :created_at, :updated_at
        )
    ");

    $now = date('Y-m-d H:i:s');
    $insertStmt->execute([
        ':ref' => $bookingRef,
        ':exp_type' => $experienceKey,
        ':exp_title' => $expConfig['title'],
        ':duration' => $expConfig['duration'],
        ':price' => $pricePerPerson,
        ':p_count' => $participantsCount,
        ':total' => $totalPrice,
        ':b_date' => $bookingDate,
        ':t_slot' => $timeSlot,
        ':p_name' => $primaryName,
        ':p_email' => $primaryEmail,
        ':p_phone' => $primaryPhone,
        ':notes' => $notes ?: null,
        ':status' => $status,
        ':pay_status' => $paymentStatus,
        ':pay_method' => $paymentMethod,
        ':created_at' => $now,
        ':updated_at' => $now
    ]);

    $bookingId = (int)$db->lastInsertId();

    // 8. Insert Participants
    $partStmt = $db->prepare("
        INSERT INTO participants (booking_id, participant_num, full_name, phone, created_at)
        VALUES (:b_id, :num, :p_name, :p_phone, :created_at)
    ");

    foreach ($cleanParticipants as $p) {
        $partStmt->execute([
            ':b_id' => $bookingId,
            ':num' => $p['num'],
            ':p_name' => $p['name'],
            ':p_phone' => $p['phone'],
            ':created_at' => $now
        ]);
    }

    $db->commit();

    // 9. If Stripe is configured and live checkout requested, create Stripe Session
    if (STRIPE_CONFIGURED && !$isDemoCheckout) {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
        $baseUrl = $protocol . $host;

        $stripePayload = [
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'unit_amount' => (int)($pricePerPerson * 100), // in cents ($350.00 = 35000)
                        'product_data' => [
                            'name' => 'MIAMI AQUA EXPERIENCE - ' . $expConfig['title'],
                            'description' => "2-Hour Adventure for {$participantsCount} guest(s) on {$bookingDate} at {$timeSlot}",
                            'images' => []
                        ]
                    ],
                    'quantity' => $participantsCount
                ]
            ],
            'mode' => 'payment',
            'customer_email' => $primaryEmail,
            'client_reference_id' => $bookingRef,
            'success_url' => $baseUrl . '/?session_id={CHECKOUT_SESSION_ID}&ref=' . $bookingRef . '#step-6',
            'cancel_url' => $baseUrl . '/?ref=' . $bookingRef . '&canceled=1#step-5',
            'metadata' => [
                'booking_ref' => $bookingRef,
                'experience' => $experienceKey,
                'booking_date' => $bookingDate,
                'time_slot' => $timeSlot,
                'participants_count' => $participantsCount
            ]
        ];

        // Call Stripe API via cURL
        $ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_USERPWD, STRIPE_SECRET_KEY . ':');
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($stripePayload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

        $stripeResponse = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $sessionData = json_decode($stripeResponse, true);

        if ($httpCode >= 200 && $httpCode < 300 && !empty($sessionData['url'])) {
            // Update session ID in database
            $updateStmt = $db->prepare("UPDATE bookings SET stripe_session_id = :sid WHERE id = :id");
            $updateStmt->execute([':sid' => $sessionData['id'], ':id' => $bookingId]);

            sendJsonResponse([
                'success' => true,
                'mode' => 'stripe',
                'booking_ref' => $bookingRef,
                'checkout_url' => $sessionData['url'],
                'session_id' => $sessionData['id']
            ]);
        } else {
            $stripeError = $sessionData['error']['message'] ?? 'Stripe session initialization failed.';
            sendJsonResponse([
                'success' => false,
                'error' => 'Stripe Error: ' . $stripeError
            ], 502);
        }
    }

    // 10. Demo Mode response
    sendJsonResponse([
        'success' => true,
        'mode' => 'demo',
        'is_demo' => true,
        'booking_ref' => $bookingRef,
        'message' => 'Test Booking confirmed successfully (Demo Mode).',
        'redirect_url' => '#step-6?ref=' . $bookingRef
    ]);

} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    sendJsonResponse([
        'success' => false,
        'error' => 'Server error: ' . $e->getMessage()
    ], 500);
}
