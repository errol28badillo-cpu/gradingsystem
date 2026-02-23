-- Elementary Grading System Database
-- Grade 1-6 with Subjects, Batch, Section Management

CREATE DATABASE IF NOT EXISTS elementary_grading_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE elementary_grading_system;

-- 1. Users Table (Admin & Teachers)
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher') NOT NULL DEFAULT 'teacher',
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    profile_image VARCHAR(255) DEFAULT 'default.png',
    status ENUM('active', 'inactive') DEFAULT 'active',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. School Year / Batch Table
CREATE TABLE school_years (
    sy_id INT AUTO_INCREMENT PRIMARY KEY,
    school_year VARCHAR(20) NOT NULL,
    start_date DATE,
    end_date DATE,
    status ENUM('active', 'inactive', 'archived') DEFAULT 'inactive',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Grade Level Table
CREATE TABLE grade_levels (
    grade_id INT AUTO_INCREMENT PRIMARY KEY,
    grade_name VARCHAR(20) NOT NULL,
    grade_order INT NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Sections Table
CREATE TABLE sections (
    section_id INT AUTO_INCREMENT PRIMARY KEY,
    grade_id INT NOT NULL,
    section_name VARCHAR(50) NOT NULL,
    adviser_id INT,
    room VARCHAR(50),
    capacity INT DEFAULT 40,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (grade_id) REFERENCES grade_levels(grade_id) ON DELETE CASCADE,
    FOREIGN KEY (adviser_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- 5. Subjects Table
CREATE TABLE subjects (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Grade Level Subjects (Subjects assigned to specific grade levels)
CREATE TABLE grade_subjects (
    gs_id INT AUTO_INCREMENT PRIMARY KEY,
    grade_id INT NOT NULL,
    subject_id INT NOT NULL,
    teacher_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (grade_id) REFERENCES grade_levels(grade_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES users(user_id) ON DELETE SET NULL,
    UNIQUE KEY unique_grade_subject (grade_id, subject_id)
);

-- 7. Students Table
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    lrn VARCHAR(20) UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    gender ENUM('Male', 'Female') NOT NULL,
    birthdate DATE,
    age INT,
    address TEXT,
    contact_number VARCHAR(20),
    parent_name VARCHAR(100),
    parent_contact VARCHAR(20),
    grade_id INT NOT NULL,
    section_id INT NOT NULL,
    sy_id INT NOT NULL,
    status ENUM('enrolled', 'dropped', 'transferred', 'graduated') DEFAULT 'enrolled',
    profile_image VARCHAR(255) DEFAULT 'default-student.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (grade_id) REFERENCES grade_levels(grade_id),
    FOREIGN KEY (section_id) REFERENCES sections(section_id),
    FOREIGN KEY (sy_id) REFERENCES school_years(sy_id)
);

-- 8. Grading Periods Table
CREATE TABLE grading_periods (
    period_id INT AUTO_INCREMENT PRIMARY KEY,
    period_name VARCHAR(20) NOT NULL,
    period_order INT NOT NULL,
    start_date DATE,
    end_date DATE,
    status ENUM('active', 'inactive', 'closed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 9. Grades Table
CREATE TABLE grades (
    grade_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    period_id INT NOT NULL,
    grade DECIMAL(5,2) NOT NULL,
    remarks VARCHAR(255),
    encoded_by INT,
    encoded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id),
    FOREIGN KEY (period_id) REFERENCES grading_periods(period_id),
    FOREIGN KEY (encoded_by) REFERENCES users(user_id),
    UNIQUE KEY unique_grade (student_id, subject_id, period_id)
);

-- 10. Final Grades Table (Computed averages)
CREATE TABLE final_grades (
    final_grade_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    final_grade DECIMAL(5,2),
    remarks ENUM('Passed', 'Failed', 'Incomplete') DEFAULT 'Passed',
    sy_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id),
    FOREIGN KEY (sy_id) REFERENCES school_years(sy_id),
    UNIQUE KEY unique_final_grade (student_id, subject_id, sy_id)
);

-- 11. General Average Table
CREATE TABLE general_averages (
    avg_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    general_average DECIMAL(5,2),
    promotion_status ENUM('Passed', 'Failed', 'With Honors', 'Top of Class') DEFAULT 'Passed',
    sy_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (sy_id) REFERENCES school_years(sy_id),
    UNIQUE KEY unique_general_avg (student_id, sy_id)
);

-- 12. Activity Logs Table
CREATE TABLE activity_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- 13. System Settings Table
CREATE TABLE system_settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    setting_name VARCHAR(50) NOT NULL UNIQUE,
    setting_value TEXT,
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Default Data

-- Default Admin Account (password: admin123)
INSERT INTO users (username, password, role, fullname, email, status) VALUES
('admin', 'admin123', 'admin', 'System Administrator', 'admin@school.edu', 'active');

-- Default School Year
INSERT INTO school_years (school_year, status) VALUES
('2024-2025', 'active');

-- Grade Levels
INSERT INTO grade_levels (grade_name, grade_order, description) VALUES
('Grade 1', 1, 'First Grade'),
('Grade 2', 2, 'Second Grade'),
('Grade 3', 3, 'Third Grade'),
('Grade 4', 4, 'Fourth Grade'),
('Grade 5', 5, 'Fifth Grade'),
('Grade 6', 6, 'Sixth Grade');

-- Subjects
INSERT INTO subjects (subject_name, subject_code, description) VALUES
('English', 'ENG', 'English Language and Reading'),
('Mathematics', 'MATH', 'Mathematics'),
('Science', 'SCI', 'Science and Technology'),
('Filipino', 'FIL', 'Filipino Language'),
('Araling Panlipunan', 'AP', 'Social Studies'),
('MAPEH', 'MAPEH', 'Music, Arts, PE, and Health'),
('Edukasyon sa Pagpapakatao', 'ESP', 'Values Education'),
('Technology and Livelihood Education', 'TLE', 'TLE');

-- Grading Periods
INSERT INTO grading_periods (period_name, period_order, status) VALUES
('1st Quarter', 1, 'active'),
('2nd Quarter', 2, 'active'),
('3rd Quarter', 3, 'active'),
('4th Quarter', 4, 'active');

-- System Settings
INSERT INTO system_settings (setting_name, setting_value, description) VALUES
('school_name', 'Elementary School', 'Name of the school'),
('school_address', 'School Address', 'School address'),
('school_contact', '123-456-7890', 'School contact number'),
('passing_grade', '75', 'Minimum passing grade'),
('honors_grade', '90', 'Minimum grade for honors'),
('current_sy', '1', 'Current active school year ID');

-- Create Indexes for Better Performance
CREATE INDEX idx_students_grade ON students(grade_id);
CREATE INDEX idx_students_section ON students(section_id);
CREATE INDEX idx_students_sy ON students(sy_id);
CREATE INDEX idx_grades_student ON grades(student_id);
CREATE INDEX idx_grades_subject ON grades(subject_id);
CREATE INDEX idx_grades_period ON grades(period_id);
CREATE INDEX idx_sections_grade ON sections(grade_id);
CREATE INDEX idx_sections_adviser ON sections(adviser_id);
