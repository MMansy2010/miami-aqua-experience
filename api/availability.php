<?php
/**
 * MIAMI AQUA EXPERIENCE - Availability API
 * Returns real-time slot availability for dates & months, preventing double-booking.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = Database::getConnection();
    $today = date('Y-m-d');
    $nowTime = date('H:i:s');

    // 1. Check for single date query
    $dateParam = isset($_GET['date']) ? trim($_GET['date']) : null;
    $monthParam = isset($_GET['month']) ? trim($_GET['month']) : null;

    if ($dateParam) {
        // Validate date format YYYY-MM-DD
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam)) {
            sendJsonResponse(['success' => false, 'error' => 'Invalid date format. Expected YYYY-MM-DD.'], 400);
        }

        $dateTimestamp = strtotime($dateParam);
        $todayTimestamp = strtotime($today);

        // Fetch existing bookings for this date that are confirmed or pending within lock window
        $stmt = $db->prepare("
            SELECT time_slot, status, created_at 
            FROM bookings 
            WHERE booking_date = :bdate 
              AND (status = 'confirmed' OR (status = 'pending' AND created_at >= :expire_time))
        ");

        $expireTime = date('Y-m-d H:i:s', strtotime('-' . PENDING_LOCK_MINUTES . ' minutes'));
        $stmt->execute([
            ':bdate' => $dateParam,
            ':expire_time' => $expireTime
        ]);
        $bookedRows = $stmt->fetchAll();

        $bookedSlots = [];
        foreach ($bookedRows as $row) {
            $bookedSlots[$row['time_slot']] = $row['status'];
        }

        $slots = [];
        foreach (DAILY_TIME_SLOTS as $slot) {
            $isPast = false;

            // Check if date is in the past
            if ($dateTimestamp < $todayTimestamp) {
                $isPast = true;
            } elseif ($dateTimestamp === $todayTimestamp) {
                // If today, check slot time
                $slotTime24 = date('H:i:s', strtotime($slot));
                if ($slotTime24 <= $nowTime) {
                    $isPast = true;
                }
            }

            $isBooked = isset($bookedSlots[$slot]);
            $status = $isBooked ? $bookedSlots[$slot] : ($isPast ? 'past' : 'available');

            $slots[] = [
                'time' => $slot,
                'available' => !$isPast && !$isBooked,
                'status' => $status,
                'label' => $isBooked ? ($status === 'confirmed' ? 'Booked' : 'Reserved') : ($isPast ? 'Passed' : 'Available')
            ];
        }

        sendJsonResponse([
            'success' => true,
            'date' => $dateParam,
            'is_today' => ($dateParam === $today),
            'slots' => $slots,
            'mode' => DEMO_MODE ? 'demo' : 'live',
            'driver' => Database::getActiveDriver()
        ]);
    }

    // 2. Month overview query
    if ($monthParam) {
        if (!preg_match('/^\d{4}-\d{2}$/', $monthParam)) {
            sendJsonResponse(['success' => false, 'error' => 'Invalid month format. Expected YYYY-MM.'], 400);
        }

        $stmt = $db->prepare("
            SELECT booking_date, COUNT(*) as booked_count 
            FROM bookings 
            WHERE booking_date LIKE :monthPattern 
              AND (status = 'confirmed' OR (status = 'pending' AND created_at >= :expire_time))
            GROUP BY booking_date
        ");

        $expireTime = date('Y-m-d H:i:s', strtotime('-' . PENDING_LOCK_MINUTES . ' minutes'));
        $stmt->execute([
            ':monthPattern' => $monthParam . '-%',
            ':expire_time' => $expireTime
        ]);
        $rows = $stmt->fetchAll();

        $dailyCounts = [];
        $totalDailySlots = count(DAILY_TIME_SLOTS);
        foreach ($rows as $row) {
            $dailyCounts[$row['booking_date']] = [
                'booked' => (int)$row['booked_count'],
                'fully_booked' => ((int)$row['booked_count'] >= $totalDailySlots)
            ];
        }

        sendJsonResponse([
            'success' => true,
            'month' => $monthParam,
            'daily_counts' => $dailyCounts,
            'mode' => DEMO_MODE ? 'demo' : 'live',
            'total_slots_per_day' => $totalDailySlots
        ]);
    }

    sendJsonResponse(['success' => false, 'error' => 'Please provide ?date=YYYY-MM-DD or ?month=YYYY-MM'], 400);

} catch (Throwable $e) {
    sendJsonResponse([
        'success' => false,
        'error' => 'Availability check failed: ' . $e->getMessage()
    ], 500);
}
