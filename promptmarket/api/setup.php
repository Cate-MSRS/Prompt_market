<?php
// ===== Database Setup — Run Once =====
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'prompt_marketplace';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$conn->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($DB_NAME);
$conn->set_charset('utf8mb4');

$sqls = [
    "CREATE TABLE IF NOT EXISTS Users (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) UNIQUE NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        role ENUM('admin','user') DEFAULT 'user',
        wallet_balance DECIMAL(12,2) DEFAULT 0.00,
        status ENUM('active','inactive','suspended') DEFAULT 'active',
        profile_image VARCHAR(500) NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS AI_Models (
        model_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) UNIQUE NOT NULL,
        description TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS Prompts (
        prompt_id INT AUTO_INCREMENT PRIMARY KEY,
        seller_id INT NOT NULL,
        model_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        prompt_text TEXT NOT NULL,
        instructions TEXT,
        price DECIMAL(12,2) NOT NULL,
        status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
        rejection_reason TEXT NULL,
        purchase_count INT DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (seller_id) REFERENCES Users(user_id),
        FOREIGN KEY (model_id) REFERENCES AI_Models(model_id)
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS Tags (
        tag_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) UNIQUE NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS Prompt_Tags (
        prompt_id INT NOT NULL,
        tag_id INT NOT NULL,
        PRIMARY KEY (prompt_id, tag_id),
        FOREIGN KEY (prompt_id) REFERENCES Prompts(prompt_id) ON DELETE CASCADE,
        FOREIGN KEY (tag_id) REFERENCES Tags(tag_id) ON DELETE CASCADE
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS Prompt_Images (
        image_id INT AUTO_INCREMENT PRIMARY KEY,
        prompt_id INT NOT NULL,
        image_url VARCHAR(500) NOT NULL,
        is_cover TINYINT(1) DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (prompt_id) REFERENCES Prompts(prompt_id) ON DELETE CASCADE
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS Transactions (
        transaction_id INT AUTO_INCREMENT PRIMARY KEY,
        buyer_id INT NOT NULL,
        prompt_id INT NOT NULL,
        amount DECIMAL(12,2) NOT NULL,
        status ENUM('success','failed','refunded') DEFAULT 'success',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (buyer_id) REFERENCES Users(user_id),
        FOREIGN KEY (prompt_id) REFERENCES Prompts(prompt_id)
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS Reviews (
        review_id INT AUTO_INCREMENT PRIMARY KEY,
        prompt_id INT NOT NULL,
        reviewer_id INT NOT NULL,
        rating INT NOT NULL CHECK(rating >= 1 AND rating <= 5),
        comment TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (prompt_id) REFERENCES Prompts(prompt_id) ON DELETE CASCADE,
        FOREIGN KEY (reviewer_id) REFERENCES Users(user_id)
    ) ENGINE=InnoDB"
];

echo "<h2>Prompt Marketplace — Database Setup</h2>";
echo "<p>Database: <strong>$DB_NAME</strong></p><hr>";

foreach ($sqls as $sql) {
    if ($conn->query($sql)) {
        // Extract table name
        preg_match('/CREATE TABLE IF NOT EXISTS (\w+)/', $sql, $m);
        echo "<p style='color:green;'>✅ Table <strong>{$m[1]}</strong> — OK</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
    }
}

// Seed data
echo "<hr><h3>Seeding Data...</h3>";

// Admin user (password: admin123)
$adminHash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT IGNORE INTO Users (username, email, password_hash, role, wallet_balance, status) VALUES (?, ?, ?, 'admin', 99999.00, 'active')");
$u = 'admin'; $e = 'admin@marketplace.com';
$stmt->bind_param('sss', $u, $e, $adminHash);
$stmt->execute();
echo $stmt->affected_rows > 0 ? "<p style='color:green;'>✅ Admin user created</p>" : "<p style='color:gray;'>ℹ️ Admin user already exists</p>";

// AI Models
$models = [
    ['ChatGPT-4o', 'OpenAI GPT-4o model'],
    ['Claude 3.5', 'Anthropic Claude 3.5 Sonnet'],
    ['Gemini Pro', 'Google Gemini Pro'],
    ['Midjourney', 'Midjourney image generation'],
    ['DALL-E 3', 'OpenAI DALL-E 3'],
    ['Stable Diffusion', 'Stability AI image generation']
];
$stmt = $conn->prepare("INSERT IGNORE INTO AI_Models (name, description) VALUES (?, ?)");
foreach ($models as $m) {
    $stmt->bind_param('ss', $m[0], $m[1]);
    $stmt->execute();
}
echo "<p style='color:green;'>✅ AI Models seeded (6)</p>";

// Tags
$tags = ['Marketing','Coding','Writing','Design','Education','Business','SEO','Social Media','Image Generation','Data Analysis'];
$stmt = $conn->prepare("INSERT IGNORE INTO Tags (name) VALUES (?)");
foreach ($tags as $t) {
    $stmt->bind_param('s', $t);
    $stmt->execute();
}
echo "<p style='color:green;'>✅ Tags seeded (10)</p>";

echo "<hr><p><strong>✅ Setup complete!</strong></p>";
echo "<p><a href='../index.html'>→ Go to Prompt Marketplace</a></p>";
echo "<p style='color:gray;font-size:0.9em;'>Admin login: admin@marketplace.com / admin123</p>";

$conn->close();
?>
