<?php
/**
 * MIAMI AQUA EXPERIENCE - Booking Status API
 * Retrieves verified booking and participant details for the Confirmation Screen.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$ref = trim($_GET['ref'] ?? '');
$sessionId = trim($_GET['session_id'] ?? '');

if (empty($ref) && empty($sessionId)) {
    sendJsonResponse(['success' => false, 'error' => 'Booking reference or Session ID is required.'], 400);
}

try {
    $db = Database::getConnection();

    // Query booking
    if (!empty($ref)) {
        $stmt = $db->prepare("SELECT * FROM bookings WHERE booking_ref = :ref");
        $stmt->execute([':ref' => $ref]);
    } else {
        $stmt = $db->prepare("SELECT * FROM bookings WHERE stripe_session_id = :sid");
        $stmt->execute([':sid' => $sessionId]);
    }

    $booking = $stmt->fetch();

    if (!$booking) {
        sendJsonResponse(['success' => false, 'error' => 'Booking record not found.'], 404);
    }

    // If Stripe session completed return, check with Stripe API if status is still pending
    if ($booking['status'] === 'pending' && !empty($booking['stripe_session_id']) && STRIPE_CONFIGURED) {
        $ch = curl_init('https://api.stripe.com/v1/checkout/sessions/' . urlencode($booking['stripe_session_id']));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, STRIPE_SECRET_KEY . ':');
        $resp = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $sess = json_decode($resp, true);
            if (($sess['payment_status'] ?? '') === 'paid') {
                $upd = $db->prepare("
                    UPDATE bookings 
                    SET status = 'confirmed', payment_status = 'paid', payment_method = 'stripe',
                        stripe_payment_intent = :pi, updated_at = :now
                    WHERE id = :id
                ");
                $upd->execute([
                    ':pi' => $sess['payment_intent'] ?? null,
                    ':now' => date('Y-m-d H:i:s'),
                    ':id' => $booking['id']
                ]);
                $booking['status'] = 'confirmed';
                $booking['payment_status'] = 'paid';
            }
        }
    }

    // Fetch participants
    $partStmt = $db->prepare("SELECT participant_num, full_name, phone FROM participants WHERE booking_id = :id ORDER BY participant_num ASC");
    $partStmt->execute([':id' => $booking['id']]);
    $participants = $partStmt->fetchAll();

    // Formatted date string
    $dateObj = DateTime::createFromFormat('Y-m-d', $booking['booking_date']);
    $formattedDate = $dateObj ? $dateObj->format('l, F j, Y') : $booking['booking_date'];

    sendJsonResponse([
        'success' => true,
        'booking' => [
            'booking_ref' => $booking['booking_ref'],
            'experience_type' => $booking['experience_type'],
            'experience_title' => $booking['experience_title'],
            'duration_hours' => (int)$booking['duration_hours'],
            'booking_date' => $booking['booking_date'],
            'formatted_date' => $formattedDate,
            'time_slot' => $booking['time_slot'],
            'participants_count' => (int)$booking['participants_count'],
            'price_per_person' => (float)$booking['price_per_person'],
            'total_price' => (float)$booking['total_price'],
            'primary_name' => $booking['primary_name'],
            'primary_email' => $booking['primary_email'],
            'primary_phone' => $booking['primary_phone'],
            'notes' => $booking['notes'],
            'status' => $booking['status'],
            'payment_status' => $booking['payment_status'],
            'payment_method' => $booking['payment_method'],
            'created_at' => $booking['created_at'],
            'participants' => $participants
        ]
    ]);

} catch (Throwable $e) {
    sendJsonResponse(['success' => false, 'error' => 'Database error: ' . $e->getMessage()], 500);
}
