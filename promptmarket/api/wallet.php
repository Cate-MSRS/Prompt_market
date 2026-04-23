<?php
// ===== Wallet API =====
require_once __DIR__ . '/db_config.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'balance':
        $userId = requireAuth();
        $stmt = $conn->prepare("SELECT wallet_balance FROM Users WHERE user_id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        jsonResponse(['wallet_balance' => floatval($row['wallet_balance'])]);
        break;

    case 'topup':
        $userId = requireAuth();
        $data = getJsonBody();
        $amount = floatval($data['amount'] ?? 0);
        if ($amount <= 0) jsonResponse(['error' => 'Invalid amount'], 400);

        $stmt = $conn->prepare("UPDATE Users SET wallet_balance = wallet_balance + ? WHERE user_id = ?");
        $stmt->bind_param('di', $amount, $userId);
        if (!$stmt->execute()) jsonResponse(['error' => 'Top-up failed'], 500);

        $stmt = $conn->prepare("SELECT wallet_balance FROM Users WHERE user_id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        jsonResponse(['success' => true, 'wallet_balance' => floatval($row['wallet_balance'])]);
        break;

    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}
?>
