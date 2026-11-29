USE kas_kelas;
ALTER TABLE students
    ADD COLUMN email VARCHAR(190) NULL AFTER phone,
    ADD COLUMN class_name VARCHAR(80) NULL AFTER email;

CREATE TABLE IF NOT EXISTS email_logs (
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NULL,
 recipient_email VARCHAR(190) NOT NULL,
 subject VARCHAR(190) NOT NULL,
 status ENUM('sent','failed') NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE SET NULL
) ENGINE=InnoDB;
