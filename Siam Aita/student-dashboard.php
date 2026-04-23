<?php
session_start();
// ตรวจสอบว่าล็อกอินแล้วหรือยัง
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// ตรวจสอบว่าเป็นนักศึกษาหรือไม่
if ($_SESSION['role'] !== 'Student') {
    header('Location: teacher-dashboard.php');
    exit();
}

// ข้อมูลจำลองวิชา (ในอนาคตจะดึงจากฐานข้อมูล)
$courses = [
    ['code' => '117-501', 'name' => 'Web Development'],
    ['code' => '117-502', 'name' => 'Database Systems'],
    ['code' => '117-503', 'name' => 'Software Engineering']
];

// วิชาที่เลือกปัจจุบัน
$current_course = isset($_GET['course']) ? $_GET['course'] : '117-501';

// ประวัติแชทจำลอง (ในอนาคตจะดึงจากฐานข้อมูลตามวิชา)
$chat_history = [
    '117-501' => [
        'การออกแบบเว็บด้วย HTML',
        'การบัญชีสีเว็บด้วย CSS',
        'การทำข้อสอบเว็บด้วย JavaScript'
    ],
    '117-502' => [
        'SQL คืออะไร',
        'การออกแบบฐานข้อมูล',
        'Normalization คืออะไร'
    ],
    '117-503' => [
        'SDLC คืออะไร',
        'Agile vs Waterfall',
        'UML Diagram'
    ]
];

$current_history = isset($chat_history[$current_course]) ? $chat_history[$current_course] : [];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - SiamAITA</title>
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
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Student'); ?></span>
            <a href="edit-profile.php" class="profile-circle" style="cursor: pointer;">
                <img src="default-profile.png" alt="Profile" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Ccircle cx=%2250%22 cy=%2250%22 r=%2250%22 fill=%22%234ade80%22/%3E%3C/svg%3E'">
            </a>
        </div>
    </div>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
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

            <!-- New Chat Button -->
            <button class="new-chat-btn" onclick="startNewChat()">New Chat</button>

            <!-- Chat History -->
            <div class="history-section">
                <h3 class="history-title">History</h3>
                <?php foreach ($current_history as $chat): ?>
                    <div class="history-item"><?php echo htmlspecialchars($chat); ?></div>
                <?php
endforeach; ?>
            </div>

            <!-- User Profile at Bottom -->
            <div class="sidebar-profile">
                <a href="edit-profile.php" class="profile-circle-small" style="cursor: pointer; text-decoration: none;">
                    <img src="default-profile.png" alt="Profile" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Ccircle cx=%2250%22 cy=%2250%22 r=%2250%22 fill=%22%234ade80%22/%3E%3C/svg%3E'">
                </a>
                <div class="profile-info">
                    <a href="edit-profile.php" class="profile-name" style="cursor: pointer; text-decoration: none; color: inherit;"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Student'); ?></a>
                    <a href="logout.php" class="logout-link">ออกจากระบบ</a>
                </div>
            </div>
        </aside>

        <!-- Main Chat Area -->
        <main class="main-content">
            <div class="chat-container" id="chatContainer">
                <div class="welcome-message">
                    <h2>ยินดีต้อนรับสู่ SiamAITA</h2>
                    <p>เลือกวิชาและเริ่มถามคำถามกับ AI ได้เลย</p>
                </div>
            </div>

            <!-- Chat Input -->
            <div class="chat-input-container">
                <div class="chat-input-wrapper">
                    <input type="text" 
                           id="chatInput" 
                           class="chat-input" 
                           placeholder="พิมพ์คำถามของคุณที่นี่..."
                           onkeypress="handleEnter(event)">
                    <button class="send-btn" onclick="sendMessage()">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M22 2L11 13M22 2L15 22L11 13M22 2L2 9L11 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </main>
    </div>

    <script>
        function startNewChat() {
            document.getElementById('chatContainer').innerHTML = `
                <div class="welcome-message">
                    <h2>เริ่มการสนทนาใหม่</h2>
                    <p>พิมพ์คำถามของคุณด้านล่าง</p>
                </div>
            `;
            document.getElementById('chatInput').value = '';
            document.getElementById('chatInput').focus();
        }

        function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            
            if (message === '') return;

            const chatContainer = document.getElementById('chatContainer');
            
            // ลบข้อความต้อนรับถ้ามี
            const welcomeMsg = chatContainer.querySelector('.welcome-message');
            if (welcomeMsg) {
                welcomeMsg.remove();
            }

            // เพิ่มข้อความของผู้ใช้
            const userMsg = document.createElement('div');
            userMsg.className = 'chat-message user-message';
            userMsg.innerHTML = `
                <div class="message-content">${escapeHtml(message)}</div>
            `;
            chatContainer.appendChild(userMsg);

            // เลื่อนลงล่างสุด
            chatContainer.scrollTop = chatContainer.scrollHeight;

            // ล้างช่องพิมพ์
            input.value = '';

            // จำลองการตอบกลับจาก AI (ในอนาคตจะเชื่อมกับ API จริง)
            setTimeout(() => {
                const aiMsg = document.createElement('div');
                aiMsg.className = 'chat-message ai-message';
                aiMsg.innerHTML = `
                    <div class="message-content">ขอบคุณสำหรับคำถาม "${escapeHtml(message)}" ระบบ AI กำลังอยู่ในระหว่างการพัฒนา</div>
                `;
                chatContainer.appendChild(aiMsg);
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }, 1000);
        }

        function handleEnter(event) {
            if (event.key === 'Enter') {
                sendMessage();
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>
