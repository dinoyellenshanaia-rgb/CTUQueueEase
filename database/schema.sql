-- Integrated Student Services and Queue Management System
-- CTU Daanbantayan Campus Database Schema
-- Offices: SAO, REGISTRAR, CLINIC, MIS, CASHIER, SSG

CREATE DATABASE IF NOT EXISTS `ctu_queue_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ctu_queue_system`;

-- Drop existing tables in reverse dependency order
DROP TABLE IF EXISTS `email_logs`;
DROP TABLE IF EXISTS `email_settings`;
DROP TABLE IF EXISTS `chat_messages`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `service_requests`;
DROP TABLE IF EXISTS `queue_tickets`;
DROP TABLE IF EXISTS `services`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `offices`;

-- 1. Offices Table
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
  `profile_photo` VARCHAR(255) NULL,
  `email_notifications` TINYINT(1) NOT NULL DEFAULT 1,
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

-- 7. Office Chat Messages Table (Student <-> Office Staff Inquiries)
CREATE TABLE `chat_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `office_id` INT NOT NULL,
  `sender_id` INT NOT NULL,
  `sender_role` ENUM('student', 'staff', 'admin') NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`office_id`) REFERENCES `offices`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`sender_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_chat_thread` (`student_id`, `office_id`, `created_at`)
) ENGINE=InnoDB;

-- 8. Email Notification Settings Table
CREATE TABLE `email_settings` (
  `id` INT PRIMARY KEY DEFAULT 1,
  `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `transport_mode` ENUM('smtp', 'phpmail', 'log_only') NOT NULL DEFAULT 'log_only',
  `smtp_host` VARCHAR(150) NULL DEFAULT 'smtp.gmail.com',
  `smtp_port` INT NOT NULL DEFAULT 587,
  `smtp_encryption` ENUM('tls', 'ssl', 'none') NOT NULL DEFAULT 'tls',
  `smtp_username` VARCHAR(150) NULL,
  `smtp_password` VARCHAR(255) NULL,
  `from_email` VARCHAR(150) NOT NULL DEFAULT 'no-reply@ctu.edu.ph',
  `from_name` VARCHAR(150) NOT NULL DEFAULT 'CTU QueueEase - Daanbantayan Campus',
  `notify_on_welcome` TINYINT(1) NOT NULL DEFAULT 1,
  `notify_on_ticket_issued` TINYINT(1) NOT NULL DEFAULT 1,
  `notify_on_ticket_called` TINYINT(1) NOT NULL DEFAULT 1,
  `notify_on_ticket_completed` TINYINT(1) NOT NULL DEFAULT 1,
  `notify_on_ticket_cancelled` TINYINT(1) NOT NULL DEFAULT 1,
  `notify_on_request_submitted` TINYINT(1) NOT NULL DEFAULT 1,
  `notify_on_request_updated` TINYINT(1) NOT NULL DEFAULT 1,
  `notify_staff_on_request` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `email_settings` (`id`) VALUES (1);

-- 9. Email Delivery Logs Table
CREATE TABLE `email_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `recipient_email` VARCHAR(150) NOT NULL,
  `recipient_name` VARCHAR(150) NULL,
  `subject` VARCHAR(200) NOT NULL,
  `body_html` MEDIUMTEXT NOT NULL,
  `event_type` VARCHAR(50) NOT NULL DEFAULT 'general',
  `status` ENUM('sent', 'logged', 'failed', 'skipped') NOT NULL DEFAULT 'logged',
  `error_message` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  INDEX `idx_email_logs_created` (`created_at`)
) ENGINE=InnoDB;

-- ========================================================
-- SEED DATA: 6 SERVICES (SAO, REGISTRAR, CLINIC, MIS, CASHIER, SSG)
-- ========================================================

-- Insert 6 Campus Offices
INSERT INTO `offices` (`id`, `office_code`, `office_name`, `description`, `location`, `counter_prefix`, `is_active`) VALUES
(1, 'SAO', 'Student Affairs Office', 'Student organizations, campus discipline, ID validation, student insurance and welfare', 'Student Center Building, 1st Floor', 'SAO', 1),
(2, 'REG', 'Registrar\'s Office', 'Student records, transcript of records (TOR), diplomas, credentials evaluation', 'Administration Building, Room 101', 'REG', 1),
(3, 'CLN', 'Campus Health Clinic', 'Medical consultations, physical exams, emergency first aid, dental checks, health clearances', 'Student Wellness Building, Ground Floor', 'CLN', 1),
(4, 'MIS', 'Management Information System', 'Student portal access, institutional email (@ctu.edu.ph), RFID card encoding, Wi-Fi support', 'ICT Building, 2nd Floor', 'MIS', 1),
(5, 'CSH', 'Cashier\'s Office', 'Payment collections, official receipt issuance, document fees, trust funds', 'Administration Building, Counter 1-2', 'CSH', 1),
(6, 'SSG', 'Supreme Student Government', 'Student council representation, semestral clearance signing, grievance desk, student assistance', 'SSG Leadership Center, Student Activity Hall', 'SSG', 1);

-- Insert Services Catalog for all 6 Offices
INSERT INTO `services` (`id`, `office_id`, `service_name`, `service_code`, `description`, `requirements`, `estimated_minutes`) VALUES
-- 1. SAO (Student Affairs Office)
(1, 1, 'Student ID Validation & Sticker', 'SAO-IDV', 'Semestral validation sticker application on student ID card', 'Valid Study Load / Registration Form, CTU Student ID', 5),
(2, 1, 'Uniform Exemption / Permit', 'SAO-UNI', 'Permit request for uniform exemption due to valid reasons', 'Letter of Request with Parent/Guardian Signature', 10),
(3, 1, 'Student Organization Accreditation & Activity Permit', 'SAO-ACT', 'Application for club accreditation and campus event approvals', 'Accomplished Activity Proposal Form, Adviser Endorsement', 15),
(4, 1, 'Certificate of Good Moral Character', 'SAO-GMC', 'Issuance of Certificate of Good Moral Standing', 'Receipt of Payment, 2x2 Photo, Clearance Slip', 10),

-- 2. REG (Registrar's Office)
(5, 2, 'Transcript of Records (TOR)', 'REG-TOR', 'Issuance of official transcript of academic records', 'Document Request Form, Clearance Slip, 2x2 Picture', 15),
(6, 2, 'Certificate of Grades (COG)', 'REG-COG', 'Certified true copy of semester grades', 'Student ID Card, Accomplished Request Slip', 10),
(7, 2, 'Certificate of Registration (COR) Verification', 'REG-COR', 'Certification of current student enrollment status and load', 'Current Study Load / Registration Form', 5),
(8, 2, 'Honorable Dismissal & Transfer Credential', 'REG-HD', 'Transfer documents for students moving to other institutions', 'Complete Semestral Clearance, School ID Surrender', 15),

-- 3. CLN (Campus Health Clinic)
(9, 3, 'Medical Examination & Health Certificate', 'CLN-MED', 'Physical examination and issuance of medical certificate for enrollment or OJT', 'Medical History Form, Laboratory Results, 1x1 Photo', 15),
(10, 3, 'General Medical Consultation & First Aid', 'CLN-AID', 'Health assessment, vital signs check, basic first aid, and OTC medication dispensing', 'CTU Student ID / Patient Chart', 10),
(11, 3, 'Dental Consultation & Oral Examination', 'CLN-DNT', 'Basic dental consultation, oral cavity examination, and oral hygiene guidance', 'Student ID Card', 15),
(12, 3, 'Medical Excuse Slip Issuance', 'CLN-EXC', 'Validation of medical absence and issuance of excuse slip for faculty', 'Valid Medical Certificate / Doctor\'s Prescription', 5),

-- 4. MIS (Management Information System)
(13, 4, 'Student Portal Account & Password Reset', 'MIS-ACC', 'Assistance for locked or forgotten student portal credentials', 'Valid Student ID Card / Proof of Enrollment', 5),
(14, 4, 'Institutional Email (@ctu.edu.ph) Activation', 'MIS-EML', 'Creation and activation of official CTU Google Workspace account', 'Certificate of Registration (COR)', 5),
(15, 4, 'RFID Student ID Card Encoding & Replacement', 'MIS-RFID', 'Encoding of smart campus RFID card or replacement of damaged/lost ID', 'Payment Receipt, Affidavit of Loss (if replacement)', 10),
(16, 4, 'Campus Wi-Fi & Technical Access Assistance', 'MIS-NET', 'Assistance connecting to CTU Campus Wi-Fi and online learning platforms', 'Enrolled Student ID', 5),

-- 5. CSH (Cashier's Office)
(17, 5, 'Document Fee Payment', 'CSH-DOC', 'Payment for TOR, certifications, diplomas, IDs, and clearances', 'Payment Order Slip from Requesting Office', 5),
(18, 5, 'Tuition & Miscellaneous Fees Payment', 'CSH-TUI', 'Cash payment of semestral dues and promissory note settlements', 'Assessment Form / Statement of Account', 8),
(19, 5, 'Graduation & Alumni Credential Fees', 'CSH-GRD', 'Payment for graduation toga, yearbook, and diploma seals', 'Graduation Clearance, Payment Slip', 5),

-- 6. SSG (Supreme Student Government)
(20, 6, 'SSG Membership Clearance Signing', 'SSG-CLR', 'Evaluation and signing of semestral student clearance slip', 'Official Clearance Form, SSG Sticker / Fee Receipt', 5),
(21, 6, 'Student Grievance & Welfare Desk', 'SSG-GRV', 'Consultation, complaint filing, and student advocacy assistance', 'Student Complaint / Incident Narrative Form', 15),
(22, 6, 'Campus Event Registration & Activity Pass', 'SSG-EVT', 'Registration and ticketing for CTU intramurals, foundation week, and seminars', 'Validated Student ID', 5),
(23, 6, 'Student Handbook & Lanyard Distribution', 'SSG-MER', 'Issuance of official CTU student handbooks and SSG ID lanyards', 'Official Receipt / Claim Stub', 5);

-- Initial Bootstrap Administrator Account
-- Default password on fresh install is 'password123' (change immediately after first login via Admin -> My Profile)
INSERT INTO `users` (`id`, `student_id_number`, `full_name`, `email`, `password`, `role`, `office_id`, `course`, `year_level`, `contact_number`) VALUES
(1, 'ADMIN-001', 'Campus Administrator', 'admin@ctu.edu.ph', '$2y$10$VU2fzS8DQoZGudAoRvjADOOSlHCec35iLdVMIQ.YtpnXNtFwsJhIy', 'admin', NULL, NULL, NULL, NULL);
