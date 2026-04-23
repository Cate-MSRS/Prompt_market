<?php
session_start();
// ตรวจสอบว่าล็อกอินแล้วหรือยัง
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// กำหนดหน้า dashboard ตามบทบาท
$dashboard_url = ($_SESSION['role'] === 'Student') ? 'student-dashboard.php' : 'teacher-dashboard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - SiamAiTA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="top-header">
        <a href="<?php echo $dashboard_url; ?>" class="logo-container" style="text-decoration: none; color: inherit; cursor: pointer;">
            <div class="logo-circle">
                <img src="logo.jpg" alt="Logo">
            </div>
            <span>SiamAITA</span>
        </a>
        <div class="header-right">
            <span class="current-course-code">117-501</span>
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></span>
            <div class="profile-circle">
                <img src="default-profile.png" alt="Profile" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Ccircle cx=%2250%22 cy=%2250%22 r=%2250%22 fill=%22%234ade80%22/%3E%3C/svg%3E'">
            </div>
        </div>
    </header>

    <div class="profile-container">
        <div class="profile-section">
            <p class="section-title">Profile picture</p>
            <div class="avatar-wrapper">
                <div id="profile-preview" class="main-avatar"></div>
                <label for="upload-photo" class="btn-edit-photo">Edit</label>
                <input type="file" id="upload-photo" hidden accept="image/*">
            </div>
        </div>

        <div id="crop-modal" class="modal">
            <div class="modal-content">
                <h3>Crop Profile Picture</h3>
                <div class="img-container">
                    <img id="image-to-crop">
                </div>
                <div class="modal-buttons">
                    <button onclick="closeModal()" class="btn-cancel">Cancel</button>
                    <button id="crop-btn" class="btn-confirm">Crop & Save</button>
                </div>
            </div>
        </div>

        <div class="info-section">
            <div class="info-group">
                <label>Student ID (รหัสนักศึกษา)</label>
                <input type="text" class="info-input" value="6604010001" readonly>
            </div>

            <div class="info-group">
                <label>First Name (ชื่อ)</label>
                <input type="text" class="info-input" value="Naphon" readonly>
            </div>

            <div class="info-group">
                <label>Last Name (นามสกุล)</label>
                <input type="text" class="info-input" value="Ruangkitjanuwat" readonly>
            </div>

            <div class="info-group">
                <label>Role (บทบาท)</label>
                <input type="text" class="info-input" value="Student" readonly>
            </div>

            <div class="info-group">
                <label>Faculty (คณะ)</label>
                <input type="text" class="info-input" value="Information Technology" readonly>
            </div>

            <div class="info-group">
                <label>Major (สาขา)</label>
                <input type="text" class="info-input" value="Computer Science" readonly>
            </div>
        </div>

        <div class="mode-section">
            <p class="section-title">Mode</p>
            <div class="mode-options">
                <label class="radio-container">
                    <input type="radio" name="theme" value="light" checked onclick="setTheme('light')">
                    <span class="radio-mark gray-dot"></span> Light Mode
                </label>
                <label class="radio-container">
                    <input type="radio" name="theme" value="dark" onclick="setTheme('dark')">
                    <span class="radio-mark white-dot"></span> Dark Mode
                </label>
            </div>
        </div>

        <div class="password-section">
            <p class="section-title">Change Password</p>
            <div id="password-error-msg" style="color: var(--error-color); margin-bottom: 15px; display: none;"></div>
            <div id="password-success-msg" style="color: green; margin-bottom: 15px; display: none;"></div>
            
            <div class="info-group">
                <label>Current Password (รหัสผ่านปัจจุบัน)</label>
                <input type="password" id="current-password" class="info-input" placeholder="Enter current password">
            </div>

            <div class="info-group">
                <label>New Password (รหัสผ่านใหม่)</label>
                <input type="password" id="new-password" class="info-input" placeholder="Enter new password">
            </div>

            <div class="info-group">
                <label>Confirm New Password (ยืนยันรหัสผ่านใหม่)</label>
                <input type="password" id="confirm-password" class="info-input" placeholder="Confirm new password">
            </div>

            <button class="btn-confirm" onclick="changePassword()" style="margin-top: 15px;">Change Password</button>
        </div>

        <div style="display:flex; justify-content:center; margin: 40px 0;">
            <button class="btn-confirm" onclick="saveProfile()">Confirm Changes</button>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script>
        let cropper;
        const uploadInput = document.getElementById('upload-photo');
        const imageToCrop = document.getElementById('image-to-crop');
        const modal = document.getElementById('crop-modal');
        let croppedImageDataURL = '';

        // เมื่อเลือกไฟล์รูป
        uploadInput.addEventListener('change', function(e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    imageToCrop.src = event.target.result;
                    modal.style.display = 'flex'; 
                    
                    if (cropper) cropper.destroy(); 
                    cropper = new Cropper(imageToCrop, {
                        aspectRatio: 1, 
                        viewMode: 1,
                    });
                };
                reader.readAsDataURL(files[0]);
            }
        });

        // เมื่อกด Crop & Save
        document.getElementById('crop-btn').addEventListener('click', function() {
            const canvas = cropper.getCroppedCanvas({ width: 300, height: 300 });
            croppedImageDataURL = canvas.toDataURL();
            
            // เปลี่ยนรูปตัวอย่างวงกลมใหญ่ในหน้า Edit
            const preview = document.getElementById('profile-preview');
            preview.style.backgroundImage = `url(${croppedImageDataURL})`;
            preview.style.backgroundColor = 'transparent';
            
            closeModal();
        });

        function closeModal() {
            modal.style.display = 'none';
            uploadInput.value = '';
        }

        // เมื่อกด Confirm Changes
        function saveProfile() {
            if (croppedImageDataURL) {
                // เปลี่ยนรูปที่มุมขวาบน (nav-avatar) ให้ตรงกับที่ครอบมา
                const navAvatar = document.getElementById('nav-avatar');
                navAvatar.style.backgroundImage = `url(${croppedImageDataURL})`;
                navAvatar.style.backgroundSize = 'cover';
                navAvatar.style.backgroundColor = 'transparent';
                
                alert('อัปเดตข้อมูลและรูปโปรไฟล์เรียบร้อยแล้ว!');
            } else {
                alert('บันทึกข้อมูลส่วนตัวเรียบร้อย!');
            }
        }

        // ฟังก์ชันเปลี่ยนรหัสผ่าน
        function changePassword() {
            const currentPassword = document.getElementById('current-password').value;
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            const errorMsg = document.getElementById('password-error-msg');
            const successMsg = document.getElementById('password-success-msg');

            // ซ่อนข้อความเดิม
            errorMsg.style.display = 'none';
            successMsg.style.display = 'none';

            // ตรวจสอบว่ากรอกครบทุกช่อง
            if (!currentPassword || !newPassword || !confirmPassword) {
                errorMsg.style.display = 'block';
                errorMsg.innerText = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
                return;
            }

            // ตรวจสอบรหัสผ่านปัจจุบัน (ในอนาคตจะเชื่อมกับฐานข้อมูล)
            if (currentPassword === 'Siam2026') {
                errorMsg.style.display = 'block';
                errorMsg.innerText = 'รหัสผ่านปัจจุบันไม่ถูกต้อง (ตัวอย่าง: ใช้รหัสผ่านอะไรก็ได้ยกเว้น Siam2026)';
                return;
            }

            // ตรวจสอบว่ารหัสผ่านใหม่ตรงกัน
            if (newPassword !== confirmPassword) {
                errorMsg.style.display = 'block';
                errorMsg.innerText = 'รหัสผ่านใหม่ไม่ตรงกัน';
                return;
            }

            // ตรวจสอบความยาวรหัสผ่าน
            if (newPassword.length < 8) {
                errorMsg.style.display = 'block';
                errorMsg.innerText = 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
                return;
            }

            // ตรวจสอบว่ารหัสผ่านใหม่ไม่เหมือนเดิม
            if (currentPassword === newPassword) {
                errorMsg.style.display = 'block';
                errorMsg.innerText = 'รหัสผ่านใหม่ต้องไม่เหมือนรหัสผ่านเดิม';
                return;
            }

            // สำเร็จ
            successMsg.style.display = 'block';
            successMsg.innerText = 'เปลี่ยนรหัสผ่านสำเร็จ!';
            
            // ล้างช่องกรอก
            document.getElementById('current-password').value = '';
            document.getElementById('new-password').value = '';
            document.getElementById('confirm-password').value = '';

            // ในอนาคตจะบันทึกลงฐานข้อมูล
            console.log('Password changed successfully');
        }

        function setTheme(theme) {
            if (theme === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
            else document.documentElement.removeAttribute('data-theme');
        }
    </script>
</body>
</html>