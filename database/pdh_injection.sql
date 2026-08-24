-- phpMyAdmin SQL Dump
-- Database: `pdh_injection`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--
CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'Super Admin', 'Full Access'),
(2, 'Pharmacist', 'Manage Drugs and Cards'),
(3, 'Nurse', 'Record Injections'),
(4, 'Doctor', 'View Only / Order'),
(5, 'Viewer', 'View Only');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--
CREATE TABLE `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--
CREATE TABLE `role_permissions` (
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `permission_id` (`permission_id`),
  CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rp_perm` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--
CREATE TABLE `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `departments` (`id`, `code`, `name`) VALUES
(1, 'OPD1', 'ห้องตรวจผู้ป่วยนอก 1'),
(2, 'PHARM', 'ห้องยา'),
(3, 'ER', 'ห้องฉุกเฉิน');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `professional_license` varchar(50) DEFAULT NULL,
  `status` enum('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `role_id` (`role_id`),
  KEY `department_id` (`department_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `fk_users_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password is 'password123'
INSERT INTO `users` (`id`, `username`, `fullname`, `password_hash`, `role_id`, `department_id`, `status`) VALUES
(1, 'admin', 'Super Administrator', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, 'ACTIVE');

-- --------------------------------------------------------

--
-- Table structure for table `drug_injection_master`
--
CREATE TABLE `drug_injection_master` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `drug_code` varchar(50) DEFAULT NULL,
  `generic_name` varchar(255) NOT NULL,
  `trade_name` varchar(255) DEFAULT NULL,
  `strength` varchar(100) DEFAULT NULL,
  `dosage_form` varchar(100) DEFAULT NULL,
  `route` varchar(50) DEFAULT NULL,
  `administration_instruction` text,
  `preparation_instruction` text,
  `storage_instruction` text,
  `warning_instruction` text,
  `monitoring_instruction` text,
  `patient_instruction` text,
  `status` enum('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  `version` int(11) DEFAULT 1,
  `approved_by` int(11) DEFAULT NULL,
  `approved_date` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `approved_by` (`approved_by`),
  CONSTRAINT `fk_drug_user` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `drug_injection_master` (`id`, `drug_code`, `generic_name`, `trade_name`, `strength`, `route`, `storage_instruction`, `patient_instruction`) VALUES
(1, 'EPO4000', 'ERYTHROPOIETIN ALFA', 'EPO', '4000 IU', 'SC', 'เก็บในตู้เย็น 2-8 องศาเซลเซียส ห้ามแช่แข็ง', 'สังเกตอาการผิดปกติ เช่น ปวดศีรษะ ความดันโลหิตสูงขึ้น');

-- --------------------------------------------------------

--
-- Table structure for table `drug_instruction_versions`
--
CREATE TABLE `drug_instruction_versions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `drug_id` int(11) NOT NULL,
  `version` int(11) NOT NULL,
  `changes_note` text,
  `changed_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `drug_id` (`drug_id`),
  CONSTRAINT `fk_drug_ver` FOREIGN KEY (`drug_id`) REFERENCES `drug_injection_master` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patient_cache`
--
CREATE TABLE `patient_cache` (
  `hn` varchar(20) NOT NULL,
  `cid` varchar(13) DEFAULT NULL,
  `prefix` varchar(50) DEFAULT NULL,
  `fname` varchar(100) DEFAULT NULL,
  `lname` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `last_sync` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`hn`),
  KEY `cid` (`cid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `patient_cache` (`hn`, `cid`, `prefix`, `fname`, `lname`, `dob`, `phone`) VALUES
('0159133', '1234567890123', 'นาย', 'ทดสอบ', 'ระบบฉีดยา', '1980-01-01', '0812345678');

-- --------------------------------------------------------

--
-- Table structure for table `injection_cards`
--
CREATE TABLE `injection_cards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `card_no` varchar(50) NOT NULL,
  `hn` varchar(20) NOT NULL,
  `vn` varchar(20) DEFAULT NULL,
  `patient_name` varchar(255) NOT NULL,
  `drug_id` int(11) NOT NULL,
  `drug_name` varchar(255) NOT NULL,
  `strength` varchar(100) DEFAULT NULL,
  `dose` varchar(50) NOT NULL,
  `dose_unit` varchar(50) NOT NULL,
  `route` varchar(50) NOT NULL,
  `frequency_type` varchar(50) NOT NULL,
  `frequency_value` int(11) DEFAULT NULL,
  `start_date` date NOT NULL,
  `total_doses` int(11) NOT NULL,
  `doctor_name` varchar(255) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `note` text,
  `status` enum('ACTIVE','COMPLETED','CANCELLED','HOLD') DEFAULT 'ACTIVE',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `card_no` (`card_no`),
  KEY `hn` (`hn`),
  KEY `drug_id` (`drug_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `fk_card_drug` FOREIGN KEY (`drug_id`) REFERENCES `drug_injection_master` (`id`),
  CONSTRAINT `fk_card_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `injection_schedules`
--
CREATE TABLE `injection_schedules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `card_id` int(11) NOT NULL,
  `sequence_no` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time DEFAULT NULL,
  `planned_dose` varchar(50) NOT NULL,
  `dose_unit` varchar(50) NOT NULL,
  `route` varchar(50) NOT NULL,
  `status` enum('APPOINTMENT','COMPLETED','RESCHEDULED','NO_SHOW','CANCELLED','HOLD') DEFAULT 'APPOINTMENT',
  `actual_datetime` datetime DEFAULT NULL,
  `injector_id` int(11) DEFAULT NULL,
  `lot_no` varchar(100) DEFAULT NULL,
  `note` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `card_id` (`card_id`),
  KEY `appointment_date` (`appointment_date`),
  KEY `injector_id` (`injector_id`),
  CONSTRAINT `fk_sched_card` FOREIGN KEY (`card_id`) REFERENCES `injection_cards` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sched_user` FOREIGN KEY (`injector_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `injection_records`
--
CREATE TABLE `injection_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `schedule_id` int(11) NOT NULL,
  `actual_date` date NOT NULL,
  `actual_time` time NOT NULL,
  `dose_administered` varchar(50) NOT NULL,
  `route` varchar(50) NOT NULL,
  `lot_no` varchar(100) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `injection_site` varchar(100) DEFAULT NULL,
  `injector_id` int(11) NOT NULL,
  `adverse_reaction` varchar(255) DEFAULT 'ไม่มี',
  `adverse_reaction_note` text,
  `note` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `schedule_id` (`schedule_id`),
  KEY `injector_id` (`injector_id`),
  CONSTRAINT `fk_record_sched` FOREIGN KEY (`schedule_id`) REFERENCES `injection_schedules` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_record_user` FOREIGN KEY (`injector_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--
CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `module` varchar(50) NOT NULL,
  `record_id` varchar(50) DEFAULT NULL,
  `hn` varchar(20) DEFAULT NULL,
  `old_value` text,
  `new_value` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `hn` (`hn`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--
CREATE TABLE `system_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `description` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `system_settings` (`setting_key`, `setting_value`, `description`) VALUES
('hospital_name', 'โรงพยาบาลปลวกแดง', 'ชื่อโรงพยาบาลสำหรับแสดงในระบบและพิมพ์');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
