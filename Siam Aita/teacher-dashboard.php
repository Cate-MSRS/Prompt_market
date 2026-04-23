<?php
session_start();
// ตรวจสอบว่าล็อกอินแล้วหรือยัง
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// ตรวจสอบว่าเป็นอาจารย์หรือไม่
if ($_SESSION['role'] !== 'Teacher') {
    header('Location: student-dashboard.php');
    exit();
}

// ข้อมูลจำลองวิชาที่อาจารย์สอน (ในอนาคตจะดึงจากฐานข้อมูล)
$courses = [
    ['code' => '117-501', 'name' => 'Web Development'],
    ['code' => '117-502', 'name' => 'Database Systems'],
    ['code' => '117-503', 'name' => 'Software Engineering']
];

// วิชาที่เลือกปัจจุบัน
$current_course = isset($_GET['course']) ? $_GET['course'] : '117-501';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - SiamAITA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
    <!-- Header -->
    <div class="top-header">
        <div class="logo-container">
            <div class="logo-circle">
                <img src="logo.jpg" alt="SiamAITA Logo">
            </div>
            <span>SiamAITA</span>
        </div>
        <div class="header-right">
            <span class="current-course-code"><?php echo htmlspecialchars($current_course); ?></span>
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Teacher'); ?></span>
            <a href="edit-profile.php" class="profile-circle" style="cursor: pointer;">
                <img src="default-profile.png" alt="Profile" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Ccircle cx=%2250%22 cy=%2250%22 r=%2250%22 fill=%22%234ade80%22/%3E%3C/svg%3E'">
            </a>
        </div>
    </div>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar teacher-sidebar">
            <!-- Courses Section -->
            <div class="sidebar-section">
                <?php foreach ($courses as $course): ?>
                    <a href="?course=<?php echo urlencode($course['code']); ?>" 
                       class="course-btn <?php echo $current_course === $course['code'] ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($course['code']); ?>
                    </a>
                <?php
endforeach; ?>
            </div>

            <!-- User Profile at Bottom -->
            <div class="sidebar-profile">
                <a href="edit-profile.php" class="profile-circle-small" style="cursor: pointer; text-decoration: none;">
                    <img src="default-profile.png" alt="Profile" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Ccircle cx=%2250%22 cy=%2250%22 r=%2250%22 fill=%22%234ade80%22/%3E%3C/svg%3E'">
                </a>
                <div class="profile-info">
                    <a href="edit-profile.php" class="profile-name" style="cursor: pointer; text-decoration: none; color: inherit;"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Teacher'); ?></a>
                    <a href="logout.php" class="logout-link">ออกจากระบบ</a>
                </div>
            </div>
        </aside>

        <!-- Main Upload Area -->
        <main class="main-content teacher-main">
            <div class="upload-container">
                <h1 class="upload-title">หรือวางไฟล์</h1>
                
                <div class="upload-area" id="uploadArea">
                    <div class="upload-icon">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <p class="upload-text">ลากไฟล์มาวางที่นี่</p>
                    <p class="upload-subtext">หรือคลิกเพื่อเลือกไฟล์</p>
                    <input type="file" id="fileInput" multiple hidden>
                </div>

                <div class="upload-buttons">
                    <button class="upload-btn" onclick="document.getElementById('fileInput').click()">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Upload
                    </button>
                    
                    <button class="drive-btn" onclick="openDrivePicker()">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L2 19.5h20L12 2z" fill="#4285F4"/>
                            <path d="M12 2l10 17.5H2L12 2z" fill="#34A853"/>
                            <path d="M2 19.5L12 2v17.5H2z" fill="#FBBC04"/>
                        </svg>
                        Drive
                    </button>
                </div>

                <!-- File List -->
                <div class="file-list" id="fileList"></div>
            </div>
        </main>

        <!-- Right Sidebar (Reserved for Future) -->
        <aside class="right-sidebar">
            <div class="placeholder-content">
                <p>พื้นที่สำหรับฟีเจอร์ในอนาคต</p>
            </div>
        </aside>
    </div>

    <script>
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const fileList = document.getElementById('fileList');

        // Drag and Drop
        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('drag-over');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('drag-over');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('drag-over');
            const files = e.dataTransfer.files;
            handleFiles(files);
        });

        fileInput.addEventListener('change', (e) => {
            handleFiles(e.target.files);
        });

        function handleFiles(files) {
            fileList.innerHTML = '';
            
            if (files.length === 0) return;

            const heading = document.createElement('h3');
            heading.textContent = 'ไฟล์ที่อัปโหลด:';
            heading.style.marginTop = '30px';
            heading.style.marginBottom = '15px';
            fileList.appendChild(heading);

            Array.from(files).forEach((file, index) => {
                const fileItem = document.createElement('div');
                fileItem.className = 'file-item';
                fileItem.innerHTML = `
                    <div class="file-info">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z" stroke-width="2"/>
                            <polyline points="13 2 13 9 20 9" stroke-width="2"/>
                        </svg>
                        <span class="file-name">${escapeHtml(file.name)}</span>
                        <span class="file-size">(${formatFileSize(file.size)})</span>
                    </div>
                    <button class="remove-btn" onclick="removeFile(${index})">×</button>
                `;
                fileList.appendChild(fileItem);
            });

            // ในอนาคตจะเพิ่มการอัปโหลดไฟล์จริงไปยังเซิร์ฟเวอร์
            console.log('Files ready to upload:', files);
        }

        function removeFile(index) {
            // ในอนาคตจะลบไฟล์จากรายการ
            console.log('Remove file at index:', index);
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        function openDrivePicker() {
            // ในอนาคตจะเชื่อมต่อกับ Google Drive API
            alert('ฟีเจอร์ Google Drive กำลังอยู่ในระหว่างการพัฒนา');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>
