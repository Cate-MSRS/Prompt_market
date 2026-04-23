<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="main-container">
        <div class="login-card">
            <h1>Change Password</h1>
            <div id="error-msg" style="color: var(--error-color); margin-bottom: 15px; display: none;"></div>

            <form onsubmit="handleChange(event)">
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" id="new-pass" class="password-input" required>
                </div>

                <div class="form-group">
                    <label>Confirm your password</label>
                    <input type="password" id="confirm-pass" class="password-input" required>
                </div>

                <div style="display:flex; justify-content:center; margin-top:20px;">
                    <button type="submit" class="btn-confirm">Confirm</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function handleChange(e) {
            e.preventDefault();
            const newPass = document.getElementById('new-pass').value;
            const confirmPass = document.getElementById('confirm-pass').value;
            const errorMsg = document.getElementById('error-msg');

            if (newPass !== confirmPass) {
                errorMsg.style.display = 'block';
                errorMsg.innerText = 'รหัสผ่านไม่ตรงกัน';
                return;
            }
            if (newPass.length < 8) {
                errorMsg.style.display = 'block';
                errorMsg.innerText = 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
                return;
            }

            alert('เปลี่ยนรหัสผ่านสำเร็จ!');
            window.location.href = 'login.php';
        }
    </script>
</body>
</html>