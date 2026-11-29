CREATE DATABASE IF NOT EXISTS kas_kelas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kas_kelas;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(60) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 name VARCHAR(120) NOT NULL,
 role ENUM('bendahara','siswa') NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE students (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL UNIQUE,
 attendance_no INT NOT NULL UNIQUE,
 name VARCHAR(120) NOT NULL,
 phone VARCHAR(25) NULL,
 email VARCHAR(190) NULL,
 class_name VARCHAR(80) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE cash_announcements (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(150) NOT NULL,
 amount DECIMAL(12,2) NOT NULL,
 due_date DATE NULL,
 description TEXT NULL,
 created_by INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE student_bills (
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NOT NULL,
 announcement_id INT NOT NULL,
 amount DECIMAL(12,2) NOT NULL,
 due_date DATE NULL,
 status ENUM('unpaid','pending','approved') NOT NULL DEFAULT 'unpaid',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_student_bill(student_id,announcement_id),
 FOREIGN KEY(student_id) REFERENCES students(id),
 FOREIGN KEY(announcement_id) REFERENCES cash_announcements(id)
) ENGINE=InnoDB;

CREATE TABLE payment_transactions (
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NOT NULL,
 bill_id INT NOT NULL,
 payment_method ENUM('cash','qris') NOT NULL,
 amount DECIMAL(12,2) NOT NULL,
 proof_image VARCHAR(255) NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 rejection_reason VARCHAR(255) NULL,
 approved_by INT NULL,
 approved_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(student_id) REFERENCES students(id),
 FOREIGN KEY(bill_id) REFERENCES student_bills(id),
 FOREIGN KEY(approved_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE expenses (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(160) NOT NULL,
 amount DECIMAL(12,2) NOT NULL,
 expense_date DATE NOT NULL,
 created_by INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE class_settings (
 id INT AUTO_INCREMENT PRIMARY KEY,
 setting_key VARCHAR(80) NOT NULL UNIQUE,
 setting_value TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NULL,
 action VARCHAR(100) NOT NULL,
 detail TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Akun demo: username admin, password AdminKas123!
-- Ganti password segera setelah login pertama.
INSERT INTO users(username,password,name,role) VALUES
('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Bendahara','bendahara');

CREATE TABLE IF NOT EXISTS email_logs (
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NULL,
 recipient_email VARCHAR(190) NOT NULL,
 subject VARCHAR(190) NOT NULL,
 status ENUM('sent','failed') NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE SET NULL
) ENGINE=InnoDB;
