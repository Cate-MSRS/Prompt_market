-- Create database if not exists
CREATE DATABASE IF NOT EXISTS siam_aita CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE siam_aita;

-- Drop tables if they exist (for clean reinstall)
DROP TABLE IF EXISTS chat_log;
DROP TABLE IF EXISTS login_log;
DROP TABLE IF EXISTS enroll;
DROP TABLE IF EXISTS users;

-- Create users table
CREATE TABLE users (
    userid VARCHAR(10) PRIMARY KEY, 
    prefix VARCHAR(20),
    fname VARCHAR(100),
    lname VARCHAR(100),
    faculty_name VARCHAR(150),
    role ENUM('Teacher','Student') NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    is_first_login TINYINT(1) DEFAULT 1
);
CREATE TABLE enroll (
    userid VARCHAR(10),
    course_id VARCHAR(50),
    course_name_th VARCHAR(255),
    course_name_en VARCHAR(255),
    upload_date DATE,
    upload_time TIME,
    filename VARCHAR(255),
    filetype VARCHAR(50),
    youtube_link VARCHAR(255),
    PRIMARY KEY (userid, course_id, filename),
    FOREIGN KEY (userid) REFERENCES users(userid)
);
CREATE TABLE login_log (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    userid VARCHAR(10),
    role ENUM('Teacher','Student'),
    start_datetime DATETIME,
    end_datetime DATETIME,
    FOREIGN KEY (userid) REFERENCES users(userid)
);
CREATE TABLE chat_log (
    chat_id INT AUTO_INCREMENT PRIMARY KEY,
    log_id INT,
    course_id VARCHAR(50),
    course_name_th VARCHAR(255),
    course_name_en VARCHAR(255),
    user_question TEXT,
    ai_answer TEXT,
    chat_date DATE,
    chat_time TIME,
    chat_title VARCHAR(255),
    FOREIGN KEY (log_id) REFERENCES login_log(log_id)
);

-- Insert sample user
-- Email: thamasorn.sak@siam.edu
-- Password: Siam12345 (hashed with bcrypt)
INSERT INTO users (userid, prefix, fname, lname, faculty_name, role, email, password_hash, is_first_login) 
VALUES ('6704800035','นาย','Thamasorn','Sakdanukulwat','Information Technology','Student','thamasorn.sak@siam.edu','$2y$10$nD7wzlugOwTveoEcye/NTex1Tm39tRirtmI6pGucstf5sAl7ZVjs6',
    1
);