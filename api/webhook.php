<?php
/**
 * MIAMI AQUA EXPERIENCE - Stripe Webhook Endpoint
 * Securely verifies webhook signatures and confirms bookings upon payment success.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$payload = file_get_contents('php://input');
$sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

// If webhook secret is set, verify signature
if (!empty(STRIPE_WEBHOOK_SECRET)) {
    if (empty($sigHeader)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing Stripe-Signature header']);
        exit;
    }

    // Verify HMAC-SHA256 signature
    $sigParts = [];
    foreach (explode(',', $sigHeader) as $part) {
        $kv = explode('=', trim($part), 2);
        if (count($kv) === 2) {
            $sigParts[$kv[0]] = $kv[1];
        }
    }

    if (!isset($sigParts['t']) || !isset($sigParts['v1'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Malformed Stripe-Signature header']);
        exit;
    }

    $timestamp = (int)$sigParts['t'];
    $expectedSignature = $sigParts['v1'];

    // Reject events older than 5 minutes to prevent replay attacks
    if (abs(time() - $timestamp) > 300) {
        http_response_code(400);
        echo json_encode(['error' => 'Signature timestamp expired']);
        exit;
    }

    $signedPayload = $timestamp . '.' . $payload;
    $computedSignature = hash_hmac('sha256', $signedPayload, STRIPE_WEBHOOK_SECRET);

    if (!hash_equals($computedSignature, $expectedSignature)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid webhook signature']);
        exit;
    }
} else {
    // If webhook secret not configured in local environment
    if (!DEMO_MODE) {
        http_response_code(500);
        echo json_encode(['error' => 'STRIPE_WEBHOOK_SECRET must be configured for live webhooks.']);
        exit;
    }
}

// Decode event
$event = json_decode($payload, true);
if (!$event || !isset($event['type'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON event payload']);
    exit;
}

try {
    $db = Database::getConnection();

    // Handle checkout.session.completed
    if ($event['type'] === 'checkout.session.completed') {
        $session = $event['data']['object'];
        $bookingRef = $session['client_reference_id'] ?? ($session['metadata']['booking_ref'] ?? null);
        $sessionId = $session['id'] ?? null;
        $paymentIntent = $session['payment_intent'] ?? null;
        $paymentStatus = $session['payment_status'] ?? 'paid';

        if ($bookingRef && $paymentStatus === 'paid') {
            $stmt = $db->prepare("
                UPDATE bookings 
                SET status = 'confirmed',
                    payment_status = 'paid',
                    payment_method = 'stripe',
                    stripe_session_id = COALESCE(:sid, stripe_session_id),
                    stripe_payment_intent = :pi,
                    updated_at = :now
                WHERE booking_ref = :ref
            ");

            $stmt->execute([
                ':sid' => $sessionId,
                ':pi' => $paymentIntent,
                ':now' => date('Y-m-d H:i:s'),
                ':ref' => $bookingRef
            ]);
        }
    }

    // Acknowledge receipt to Stripe
    http_response_code(200);
    echo json_encode(['received' => true]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Webhook processing failed: ' . $e->getMessage()]);
}
