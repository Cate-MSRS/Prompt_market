<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check your Email - SiamAiTA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="main-container">
        <div class="login-card">
            
            <h1>Check your Email</h1>

            <div class="otp-icon-container">
                <svg width="100" height="90" viewBox="0 0 100 90" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="10" y="20" width="80" height="60" rx="10" stroke="#000" stroke-width="4" fill="white"/>
                    <path d="M10 30 L50 60 L90 30" stroke="#000" stroke-width="4" fill="none"/>
                    
                    <path d="M75 10 L80 5" stroke="#000" stroke-width="3" stroke-linecap="round"/>
                    <path d="M85 18 L92 12" stroke="#000" stroke-width="3" stroke-linecap="round"/>

                    <circle cx="75" cy="70" r="18" fill="black" stroke="white" stroke-width="3"/>
                    <path d="M68 70 L73 75 L82 63" stroke="white" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <p class="otp-label">Confirm OTP</p>

            <form onsubmit="handleOTP(event)">
                <div class="otp-group">
                    <input type="text" class="otp-input" maxlength="1" oninput="moveToNext(this, 0)">
                    <input type="text" class="otp-input" maxlength="1" oninput="moveToNext(this, 1)">
                    <input type="text" class="otp-input" maxlength="1" oninput="moveToNext(this, 2)">
                    <input type="text" class="otp-input" maxlength="1" oninput="moveToNext(this, 3)">
                    <input type="text" class="otp-input" maxlength="1" oninput="moveToNext(this, 4)">
                    <input type="text" class="otp-input" maxlength="1" oninput="moveToNext(this, 5)">
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn-confirm">Confirm</button>
                </div>
            </form>

        </div>
    </div>

    <script>
        // ฟังก์ชัน: พิมพ์แล้วเลื่อนไปช่องถัดไปอัตโนมัติ
        function moveToNext(element, index) {
            // ถ้ามีการพิมพ์ตัวอักษร (value ยาว >= 1)
            if (element.value.length >= 1) {
                const allInputs = document.getElementsByClassName('otp-input');
                
                // ถ้ายังไม่ใช่ช่องสุดท้าย ให้ย้ายไปช่องถัดไป
                if (index < allInputs.length - 1) {
                    allInputs[index + 1].focus();
                }
            }
        }

        // ฟังก์ชัน: กด Confirm แล้วไปหน้าตั้งรหัสผ่านใหม่
        function handleOTP(e) {
            e.preventDefault();
            
            // ดึงค่าจากทั้ง 6 ช่องมาต่อกัน
            const inputs = document.getElementsByClassName('otp-input');
            let otpCode = '';
            for(let input of inputs) {
                otpCode += input.value;
            }

            // ตรวจสอบว่าครบ 6 หลักไหม
            if(otpCode.length < 6) {
                alert('กรุณากรอกรหัส OTP ให้ครบ 6 หลัก');
                return;
            }

            // ถ้าครบแล้ว ไปหน้าเปลี่ยนรหัสผ่าน
            window.location.href = 'change-password.php';
        }

        // เพิ่มเติม: กด Backspace แล้วถอยหลังได้ (Optional UX)
        document.querySelectorAll('.otp-input').forEach((input, idx) => {
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && input.value === '' && idx > 0) {
                    document.getElementsByClassName('otp-input')[idx - 1].focus();
                }
            });
        });
    </script>
</body>
</html>