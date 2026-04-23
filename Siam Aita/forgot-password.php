<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="main-container">
        <div class="login-card">
            <h1>Forgot Password</h1>
            
            <p style="color:var(--text-secondary); margin-bottom:20px;">
                กรอกอีเมลของคุณเพื่อรับรหัส OTP
            </p>

            <form onsubmit="handleForgot(event)">
                <div class="form-group">
                    <label>Email Address</label>
                    <div class="email-input-group">
                        <input type="text" id="email" required placeholder="username">
                        <span class="email-domain">@siam.edu</span>
                    </div>
                </div>

                <button type="submit" class="btn-confirm">Send OTP</button>
                
                <div class="links-container" style="justify-content: center; margin-top: 20px;">
                    <a href="login.php">Back to Login</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function handleForgot(e) {
            e.preventDefault();
            // ในการใช้งานจริงต้องมี Code ส่งเมลตรงนี้
            // เปลี่ยนหน้าไปยังหน้ากรอก OTP
            window.location.href = 'otp.php';
        }
    </script>
</body>
</html>