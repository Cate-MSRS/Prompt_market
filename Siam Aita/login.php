<?php
session_start();

// Include database connection
require_once 'db.php';

// ถ้าล็อกอินแล้ว redirect ไปหน้า dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'Student') {
        header('Location: student-dashboard.php');
    }
    else {
        header('Location: teacher-dashboard.php');
    }
    exit();
}

// จัดการการ login
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        try {
            // สร้าง email จาก username
            $email = $username . '@siam.edu';

            // ค้นหาผู้ใช้จากฐานข้อมูล
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // ตรวจสอบว่าพบผู้ใช้และรหัสผ่านถูกต้อง
            if ($user && password_verify($password, $user['password_hash'])) {
                // สร้าง session
                session_regenerate_id(true); // ป้องกัน session fixation
                $_SESSION['user_id'] = $user['userid'];
                $_SESSION['username'] = $username;
                $_SESSION['user_name'] = $user['fname'] . ' ' . $user['lname'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];

                // บันทึก login log (optional - สามารถเพิ่มในอนาคต)
                // $logStmt = $pdo->prepare("INSERT INTO login_log (userid, role, start_datetime) VALUES (?, ?, NOW())");
                // $logStmt->execute([$user['userid'], $user['role']]);

                // redirect ไปหน้า dashboard ตามบทบาท
                if ($user['role'] === 'Student') {
                    header('Location: student-dashboard.php');
                }
                else {
                    header('Location: teacher-dashboard.php');
                }
                exit();
            }
            else {
                $error = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
            }
        }
        catch (PDOException $e) {
            error_log("Login Error: " . $e->getMessage());
            $error = 'เกิดข้อผิดพลาดในระบบ กรุณาลองใหม่อีกครั้ง';
        }
    }
    else {
        $error = 'กรุณากรอกอีเมลและรหัสผ่าน';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiamAiTA Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="main-container">
        <div class="login-card">
            <h1>Login</h1>
            
            <?php if (isset($error)): ?>
                <div id="message-box" style="display: block; color: #d93025; margin-bottom: 20px; padding: 10px; border-radius: 8px;">
                    ⚠ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php
endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Email Address</label>
                    <div class="email-input-group">
                        <input type="text" name="username" id="username" placeholder="username" required>
                        <span class="email-domain">@siam.edu</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="password-input" placeholder="Enter your password" required>
                </div>

                <div class="links-container">
                    <a href="forgot-password.php">Forgot your password?</a>
                </div>

                <button type="submit" class="btn-confirm">Confirm</button>
            </form>
        </div>
    </div>

</body>
</html>