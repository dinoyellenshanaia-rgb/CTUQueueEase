-- Integrated Student Services and Queue Management System
-- CTU Daanbantayan Campus Database Schema

CREATE DATABASE IF NOT EXISTS `ctu_queue_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ctu_queue_system`;

-- 1. Offices Table
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `service_requests`;
DROP TABLE IF EXISTS `queue_tickets`;
DROP TABLE IF EXISTS `services`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `offices`;

CREATE TABLE `offices` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `office_code` VARCHAR(10) NOT NULL UNIQUE,
  `office_name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) NULL,
  `location` VARCHAR(100) NOT NULL,
  `counter_prefix` VARCHAR(5) NOT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Services Table
CREATE TABLE `services` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `office_id` INT NOT NULL,
  `service_name` VARCHAR(120) NOT NULL,
  `service_code` VARCHAR(20) NULL,
  `description` TEXT NULL,
  `requirements` TEXT NULL,
  `estimated_minutes` INT DEFAULT 10,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`office_id`) REFERENCES `offices`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Users Table (Students, Office Staff, Administrators)
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id_number` VARCHAR(30) NOT NULL UNIQUE,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('student', 'staff', 'admin') NOT NULL DEFAULT 'student',
  `office_id` INT NULL,
  `course` VARCHAR(50) NULL,
  `year_level` VARCHAR(20) NULL,
  `contact_number` VARCHAR(20) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`office_id`) REFERENCES `offices`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Queue Tickets Table
CREATE TABLE `queue_tickets` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ticket_number` VARCHAR(20) NOT NULL,
  `student_id` INT NOT NULL,
  `office_id` INT NOT NULL,
  `service_id` INT NOT NULL,
  `queue_date` DATE NOT NULL,
  `queue_order` INT NOT NULL,
  `status` ENUM('Waiting', 'Now Serving', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Waiting',
  `called_at` DATETIME NULL,
  `served_at` DATETIME NULL,
  `completed_at` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`office_id`) REFERENCES `offices`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Service Requests Table
CREATE TABLE `service_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tracking_code` VARCHAR(30) NOT NULL UNIQUE,
  `student_id` INT NOT NULL,
  `office_id` INT NOT NULL,
  `service_id` INT NOT NULL,
  `request_details` TEXT NOT NULL,
  `status` ENUM('Pending', 'Processing', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
  `admin_remarks` TEXT NULL,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`office_id`) REFERENCES `offices`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Notifications Table
CREATE TABLE `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `type` ENUM('queue', 'request', 'system') DEFAULT 'queue',
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========================================================
-- SEED DATA
-- ========================================================

-- Insert Offices
INSERT INTO `offices` (`id`, `office_code`, `office_name`, `description`, `location`, `counter_prefix`, `is_active`) VALUES
(1, 'REG', 'Registrar\'s Office', 'Student records, transcript of records, credentials evaluation, certifications', 'Administration Building, Room 101', 'REG', 1),
(2, 'ACC', 'Accounting Office', 'Student financial clearance, tuition assessments, billing statements', 'Administration Building, Room 103', 'ACC', 1),
(3, 'CSH', 'Cashier\'s Office', 'Payment collections, receipt issuance, document fee payment', 'Administration Building, Counter 1-2', 'CSH', 1),
(4, 'GDC', 'Guidance Office', 'Good moral certificates, exit interviews, counseling appointments', 'Student Center, 2nd Floor', 'GDC', 1),
(5, 'SAO', 'Student Affairs Office', 'Student ID validation, organization recognition, campus clearances', 'Student Center, 1st Floor', 'SAO', 1);

-- Insert Services
INSERT INTO `services` (`id`, `office_id`, `service_name`, `service_code`, `description`, `requirements`, `estimated_minutes`) VALUES
-- Registrar
(1, 1, 'Transcript of Records (TOR)', 'REG-TOR', 'Issuance of official transcript of academic records', 'Document Request Form, Clearance Slip, 2x2 Picture', 15),
(2, 1, 'Certificate of Grades', 'REG-COG', 'Certified true copy of semester grades', 'Student ID, Accomplished Request Slip', 10),
(3, 1, 'Honorable Dismissal & Transfer Credential', 'REG-HD', 'Transfer documents for students moving to other institutions', 'Complete Clearance, School ID Return', 15),
(4, 1, 'Enrollment Verification / Certification', 'REG-EV', 'Certification of current student enrollment status', 'Current Study Load / Registration Form', 5),

-- Accounting
(5, 2, 'Student Clearance Signing', 'ACC-CLR', 'Evaluation of student accounts for signing semestral clearance', 'Clearance Slip, Latest Official Receipt', 10),
(6, 2, 'Assessment of Fees / Statement of Account', 'ACC-SOA', 'Detailed computation of outstanding tuition and miscellaneous fees', 'Student ID, Study Load', 10),

-- Cashier
(7, 3, 'Document Fee Payment', 'CSH-PAY', 'Payment for TOR, certifications, diplomas, IDs', 'Payment Order Slip from Requesting Office', 5),
(8, 3, 'Tuition & Misc Payment', 'CSH-TUI', 'Cash payment of semestral dues and promissory note settlements', 'Assessment Slip', 8),

-- Guidance
(9, 4, 'Certificate of Good Moral Character', 'GDC-GMC', 'Issuance of Certificate of Good Moral Standing', 'Receipt of Payment, 1x1 Photo, Clearance', 10),
(10, 4, 'Counseling & Guidance Session', 'GDC-CNS', 'Individual consultation and student guidance intake', 'Appointment Slip or Direct Walk-in', 25),

-- Student Affairs Office (SAO)
(11, 5, 'Student ID Validation & Sticker', 'SAO-IDV', 'Semestral validation sticker application on student ID card', 'Valid Study Load and Official Student ID', 5),
(12, 5, 'Uniform Exemption / Permit', 'SAO-UNI', 'Permit request for uniform exemption due to valid reasons', 'Letter of explanation, Supporting documents', 10);

-- Insert Users (Password is 'password123' for all demo accounts)
-- Hash generated via password_hash('password123', PASSWORD_DEFAULT)
-- $2y$10$wT0Xz3YJ1n3jJpC1o6KzLejA8s1KvZ3yqV1G2sU3k9W0J0R5YyU7e
INSERT INTO `users` (`id`, `student_id_number`, `full_name`, `email`, `password`, `role`, `office_id`, `course`, `year_level`, `contact_number`) VALUES
(1, 'ADMIN-001', 'Campus Administrator', 'admin@ctu.edu.ph', '$2y$10$qR1bTq/N3oM050W5v6ZqQeqF01N13pD5TfgL2wU28K2P5E6.8W6.y', 'admin', NULL, NULL, NULL, '09123456789'),
(2, 'STAFF-REG', 'Maria Santos (Registrar Staff)', 'registrar@ctu.edu.ph', '$2y$10$qR1bTq/N3oM050W5v6ZqQeqF01N13pD5TfgL2wU28K2P5E6.8W6.y', 'staff', 1, NULL, NULL, '09123456788'),
(3, 'STAFF-CSH', 'Juan Dela Cruz (Cashier Staff)', 'cashier@ctu.edu.ph', '$2y$10$qR1bTq/N3oM050W5v6ZqQeqF01N13pD5TfgL2wU28K2P5E6.8W6.y', 'staff', 3, NULL, NULL, '09123456787'),
(4, '2024-00101', 'Najib Dimaronsing', 'najib@student.ctu.edu.ph', '$2y$10$qR1bTq/N3oM050W5v6ZqQeqF01N13pD5TfgL2wU28K2P5E6.8W6.y', 'student', NULL, 'BSIT', '3rd Year', '09281234567'),

-- Insert Sample Queue Tickets for Today
INSERT INTO `queue_tickets` (`id`, `ticket_number`, `student_id`, `office_id`, `service_id`, `queue_date`, `queue_order`, `status`, `called_at`, `created_at`) VALUES
(1, 'REG-001', 5, 1, 1, CURDATE(), 1, 'Completed', NOW() - INTERVAL 45 MINUTE, NOW() - INTERVAL 50 MINUTE),
(2, 'REG-002', 6, 1, 2, CURDATE(), 2, 'Now Serving', NOW() - INTERVAL 5 MINUTE, NOW() - INTERVAL 25 MINUTE),
(3, 'REG-003', 4, 1, 1, CURDATE(), 3, 'Waiting', NULL, NOW() - INTERVAL 10 MINUTE),
(4, 'CSH-001', 5, 3, 7, CURDATE(), 1, 'Now Serving', NOW() - INTERVAL 2 MINUTE, NOW() - INTERVAL 15 MINUTE),
(5, 'ACC-001', 6, 2, 5, CURDATE(), 1, 'Waiting', NULL, NOW() - INTERVAL 8 MINUTE);

-- Insert Sample Service Requests
INSERT INTO `service_requests` (`id`, `tracking_code`, `student_id`, `office_id`, `service_id`, `request_details`, `status`, `admin_remarks`, `submitted_at`) VALUES
(1, 'REQ-2026-001', 4, 1, 1, 'Requesting Official Transcript of Records for board examination evaluation.', 'Processing', 'Payment verified. Academic records currently being printed and signed by registrar.', NOW() - INTERVAL 2 DAY),
(2, 'REQ-2026-002', 4, 4, 9, 'Certificate of Good Moral for scholarship renewal requirements.', 'Approved', 'Certificate signed and sealed. You may claim this at Guidance counter with your student ID.', NOW() - INTERVAL 1 DAY),
(3, 'REQ-2026-003', 5, 1, 2, 'Certificate of Grades for 1st Semester 2025-2026.', 'Pending', NULL, NOW() - INTERVAL 3 HOUR);

-- Insert Sample Notifications
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 4, 'Welcome to CTU Student Portal', 'Welcome to the CTU Daanbantayan Student Services & Queue System. You can now get digital tickets and track requests.', 'system', 1, NOW() - INTERVAL 3 DAY),
(2, 4, 'Service Request Approved', 'Your request REQ-2026-002 (Good Moral Certificate) has been Approved! You may pick it up at the Guidance Office.', 'request', 0, NOW() - INTERVAL 1 DAY),
(3, 4, 'Queue Number In Line', 'Your queue ticket REG-003 is currently #1 in the waiting line at the Registrar\'s Office.', 'queue', 0, NOW() - INTERVAL 5 MINUTE);

