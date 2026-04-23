<?php
// ===== Auth API =====
require_once __DIR__ . '/db_config.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        $data = getJsonBody();
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $confirm = $data['confirm_password'] ?? '';

        if (!$username || !$email || !$password || !$confirm) jsonResponse(['error' => 'All fields are required'], 400);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(['error' => 'Invalid email format'], 400);
        if (strlen($password) < 6) jsonResponse(['error' => 'Password must be at least 6 characters'], 400);
        if ($password !== $confirm) jsonResponse(['error' => 'Passwords do not match'], 400);

        // Check duplicates
        $stmt = $conn->prepare("SELECT user_id FROM Users WHERE username = ? OR email = ?");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) jsonResponse(['error' => 'Username or email already exists'], 400);

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO Users (username, email, password_hash, role, wallet_balance, status) VALUES (?, ?, ?, 'user', 0, 'active')");
        $stmt->bind_param('sss', $username, $email, $hash);
        if (!$stmt->execute()) jsonResponse(['error' => 'Registration failed'], 500);

        $userId = $stmt->insert_id;
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = 'user';
        jsonResponse(['user_id' => $userId, 'username' => $username, 'email' => $email, 'role' => 'user', 'wallet_balance' => 0]);
        break;

    case 'login':
        $data = getJsonBody();
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (!$email || !$password) jsonResponse(['error' => 'Email and password are required'], 400);

        $stmt = $conn->prepare("SELECT * FROM Users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if (!$user) jsonResponse(['error' => 'User not found'], 404);
        if ($user['status'] !== 'active') jsonResponse(['error' => 'Account is inactive or suspended'], 403);
        if (!password_verify($password, $user['password_hash'])) jsonResponse(['error' => 'Invalid password'], 401);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        jsonResponse([
            'user_id' => $user['user_id'], 'username' => $user['username'],
            'email' => $user['email'], 'role' => $user['role'],
            'wallet_balance' => floatval($user['wallet_balance'])
        ]);
        break;

    case 'logout':
        session_destroy();
        jsonResponse(['success' => true]);
        break;

    case 'session':
        if (!isset($_SESSION['user_id'])) jsonResponse(['logged_in' => false]);
        $stmt = $conn->prepare("SELECT user_id, username, email, role, wallet_balance, status, created_at FROM Users WHERE user_id = ?");
        $stmt->bind_param('i', $_SESSION['user_id']);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if (!$user || $user['status'] !== 'active') { session_destroy(); jsonResponse(['logged_in' => false]); }
        jsonResponse(['logged_in' => true, 'user_id' => $user['user_id'], 'username' => $user['username'], 'email' => $user['email'], 'role' => $user['role'], 'wallet_balance' => floatval($user['wallet_balance']), 'created_at' => $user['created_at']]);
        break;

    case 'update_profile':
        $userId = requireAuth();
        $data = getJsonBody();
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');

        if (!$username || !$email) jsonResponse(['error' => 'Username and email required'], 400);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(['error' => 'Invalid email'], 400);

        $stmt = $conn->prepare("SELECT user_id FROM Users WHERE (username = ? OR email = ?) AND user_id != ?");
        $stmt->bind_param('ssi', $username, $email, $userId);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) jsonResponse(['error' => 'Username or email already taken'], 400);

        $stmt = $conn->prepare("UPDATE Users SET username = ?, email = ? WHERE user_id = ?");
        $stmt->bind_param('ssi', $username, $email, $userId);
        if (!$stmt->execute()) jsonResponse(['error' => 'Update failed'], 500);

        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        jsonResponse(['success' => true]);
        break;

    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}
?>
