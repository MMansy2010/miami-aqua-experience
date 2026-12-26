<?php
/**
 * MIAMI AQUA EXPERIENCE - Admin Bookings Inspection API
 * Allows viewing all reservations, testing double-booking logic, and managing slots.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = Database::getConnection();

    // Action handling (e.g. clear test bookings)
    $action = $_GET['action'] ?? '';
    if ($action === 'clear_test') {
        $db->exec("DELETE FROM bookings WHERE payment_method = 'demo_mode'");
        sendJsonResponse(['success' => true, 'message' => 'Demo bookings cleared successfully.']);
    }

    $stmt = $db->query("
        SELECT b.*, COUNT(p.id) as participant_entries
        FROM bookings b
        LEFT JOIN participants p ON b.id = p.booking_id
        GROUP BY b.id
        ORDER BY b.booking_date DESC, b.time_slot ASC
    ");
    $bookings = $stmt->fetchAll();

    // Summary stats
    $totalBookings = count($bookings);
    $confirmedBookings = 0;
    $totalRevenue = 0.0;
    foreach ($bookings as $b) {
        if ($b['status'] === 'confirmed') {
            $confirmedBookings++;
            $totalRevenue += (float)$b['total_price'];
        }
    }

    sendJsonResponse([
        'success' => true,
        'driver' => Database::getActiveDriver(),
        'mode' => DEMO_MODE ? 'demo' : 'live',
        'stats' => [
            'total_bookings' => $totalBookings,
            'confirmed' => $confirmedBookings,
            'total_revenue' => $totalRevenue
        ],
        'bookings' => $bookings
    ]);

} catch (Throwable $e) {
    sendJsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
