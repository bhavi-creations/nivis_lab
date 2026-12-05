<?php
require_once __DIR__ . '/razorpay_config.php';
require_once __DIR__ . '/customer_auth.php';

header('Content-Type: application/json');
header('Cache-Control: no-store');

function jsonResponse($payload, $status = 200)
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

function postJson(string $url, array $payload, array $headers = []): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => array_merge(['Content-Type: application/json'], $headers),
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    return [
        'response' => $response,
        'http_code' => $httpCode,
        'error' => $error
    ];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);
$orderId = trim((string) ($input['order_id'] ?? ''));
$paymentId = trim((string) ($input['razorpay_payment_id'] ?? ''));
$gatewayOrderId = trim((string) ($input['razorpay_order_id'] ?? ''));
$signature = trim((string) ($input['razorpay_signature'] ?? ''));

if (!$orderId || !$paymentId || !$gatewayOrderId || !$signature) {
    jsonResponse(['success' => false, 'message' => 'Missing payment verification fields.'], 400);
}

$confirmationUrl = 'order-confirmation.php?order=' . rawurlencode($orderId);
$verificationHash = hash('sha256', json_encode([$gatewayOrderId, $paymentId, $signature]));
$confirmed = $_SESSION['nivis_confirmed_orders'][$orderId] ?? null;
if ($confirmed && hash_equals($confirmed['verification_hash'], $verificationHash)) {
    jsonResponse(['success' => true, 'order_id' => $orderId, 'confirmation_url' => $confirmationUrl, 'api_updated' => true]);
}

$pending = $_SESSION['nivis_checkout_payments'][$orderId] ?? null;
if ($pending && !hash_equals($pending['gateway_id'], $gatewayOrderId)) {
    jsonResponse(['success' => false, 'message' => 'The payment does not match this order.'], 422);
}

// Verify through Evershop so the backend uses the Razorpay settings record.
$evershopApiBaseUrl = rtrim(getenv('EVERSHOP_API_BASE_URL') ?: EVERSHOP_API_BASE_URL, '/');
$verifyResult = postJson($evershopApiBaseUrl . '/razorpay/verify', [
    'order_id' => $orderId,
    'razorpay_payment_id' => $paymentId,
    'razorpay_order_id' => $gatewayOrderId,
    'razorpay_signature' => $signature
]);

$apiSuccess = false;
if (!$verifyResult['error'] && $verifyResult['http_code'] >= 200 && $verifyResult['http_code'] < 300) {
    $verifyData = json_decode((string) $verifyResult['response'], true);
    if (empty($verifyData['error']) && empty($verifyData['errors'])
        && ($verifyData['success'] ?? true) === true
        && ($verifyData['data']['verified'] ?? true) === true
        && (isset($verifyData['data']) || isset($verifyData['success']))) {
        $apiSuccess = true;
    }
}

if (!$apiSuccess) {
    if ($verifyResult['error']) {
        error_log('Evershop Razorpay verify API connection error: ' . $verifyResult['error']);
    } else {
        $errorData = json_decode((string) $verifyResult['response'], true);
        error_log('Evershop Razorpay verify failed: ' . ($errorData['error']['message'] ?? 'Unknown error'));
    }

    jsonResponse([
        'success' => false,
        'message' => 'Payment verification failed in Evershop.',
        'order_id' => $orderId,
        'gateway_order_id' => $gatewayOrderId,
        'payment_id' => $paymentId,
        'api_updated' => false
    ], 502);
}

$_SESSION['nivis_confirmed_orders'][$orderId] = [
    'order_number' => $pending['order_number'] ?? '',
    'amount_subunits' => $pending['amount_subunits'] ?? null,
    'verification_hash' => $verificationHash
];
$_SESSION['nivis_confirmed_orders'] = array_slice($_SESSION['nivis_confirmed_orders'], -10, null, true);
unset($_SESSION['nivis_checkout_payments'][$orderId]);
if ($pending && ($_SESSION['evershop_cart_uuid'] ?? null) === $pending['cart_id']) {
    unset($_SESSION['evershop_cart_uuid'], $_SESSION['evershop_coupon_code']);
}

jsonResponse([
    'success' => true,
    'message' => 'Payment verified successfully.',
    'order_id' => $orderId,
    'gateway_order_id' => $gatewayOrderId,
    'payment_id' => $paymentId,
    'confirmation_url' => $confirmationUrl,
    'api_updated' => $apiSuccess
]);
?>
