-- Student Feedback & Lecturer Evaluation System Database Schema

CREATE DATABASE IF NOT EXISTS feedback_system;
USE feedback_system;

-- Users table (for students, lecturers, and admins)
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    user_type ENUM('student', 'lecturer', 'admin') NOT NULL,
    student_id VARCHAR(50) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) UNIQUE NOT NULL,
    course_name VARCHAR(200) NOT NULL,
    lecturer_id INT NOT NULL,
    semester VARCHAR(20),
    academic_year VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lecturer_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Enrollments table (students enrolled in courses)
CREATE TABLE IF NOT EXISTS enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
);

-- Feedback submissions table
CREATE TABLE IF NOT EXISTS feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    lecturer_id INT NOT NULL,
    rating_1 INT NOT NULL CHECK (rating_1 BETWEEN 1 AND 5),
    rating_2 INT NOT NULL CHECK (rating_2 BETWEEN 1 AND 5),
    rating_3 INT NOT NULL CHECK (rating_3 BETWEEN 1 AND 5),
    rating_4 INT NOT NULL CHECK (rating_4 BETWEEN 1 AND 5),
    rating_5 INT NOT NULL CHECK (rating_5 BETWEEN 1 AND 5),
    comments TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    FOREIGN KEY (lecturer_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_feedback (student_id, course_id)
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password, email, full_name, user_type) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@university.edu', 'System Administrator', 'admin');

-- Insert sample lecturer (password: lecturer123)
INSERT INTO users (username, password, email, full_name, user_type, student_id) VALUES
('lecturer1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lecturer1@university.edu', 'Mr.H.M.C.BHINDAGODA', 'lecturer', '2020/ICTS/103');

-- Insert sample students (password: student123)
INSERT INTO users (username, password, email, full_name, user_type, student_id) VALUES
('student1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student1@university.edu', 'HETTIARACHCHI R.P.R.', 'student', '2021/ICTS/12'),
('student2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student2@university.edu', 'WADUWATHTHA W.A.M.', 'student', '2021/ICTS/50'),
('student3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student3@university.edu', 'RANASINGHA K.M.A.G.P.K.', 'student', '2021/ICTS/89'),
('student4', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student4@university.edu', 'THUSHANTH T', 'student', '2021/ICTS/124');

-- Insert sample courses
INSERT INTO courses (course_code, course_name, lecturer_id, semester, academic_year) VALUES
('CS101', 'Introduction to Computer Science', 2, 'Fall', '2024-2025'),
('CS201', 'Data Structures and Algorithms', 2, 'Fall', '2024-2025'),
('CS301', 'Database Systems', 2, 'Fall', '2024-2025');

-- Insert sample enrollments
INSERT INTO enrollments (student_id, course_id) VALUES
(2, 1), (2, 2), (2, 3),
(3, 1), (3, 2),
(4, 1), (4, 3),
(5, 2), (5, 3);
