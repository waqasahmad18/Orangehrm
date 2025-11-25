-- Break Configuration Table
CREATE TABLE IF NOT EXISTS `ohrm_break_configuration` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `break_type` varchar(50) NOT NULL,
  `max_duration_minutes` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_break_type` (`break_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert Default Break Types
INSERT IGNORE INTO `ohrm_break_configuration` (`name`, `break_type`, `max_duration_minutes`, `is_active`)
VALUES 
  ('Dinner Break', 'dinner', 60, 1),
  ('Prayer Break', 'prayer', 30, 1);

-- Employee Break Table
CREATE TABLE IF NOT EXISTS `ohrm_employee_break` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emp_number` int(11) NOT NULL,
  `attendance_id` int(11) DEFAULT NULL,
  `break_config_id` int(11) NOT NULL,
  `break_start_time` datetime NOT NULL,
  `break_end_time` datetime DEFAULT NULL,
  `duration_seconds` int(11) DEFAULT NULL,
  `exceeded_seconds` int(11) DEFAULT 0,
  `date` date NOT NULL,
  `status` varchar(20) DEFAULT 'active',
  PRIMARY KEY (`id`),
  KEY `idx_emp_break_emp_number` (`emp_number`),
  KEY `idx_emp_break_date` (`date`),
  KEY `idx_emp_break_status` (`status`),
  KEY `fk_emp_break_config` (`break_config_id`),
  KEY `fk_emp_break_attendance` (`attendance_id`),
  CONSTRAINT `fk_emp_break_employee` FOREIGN KEY (`emp_number`) REFERENCES `hs_hr_employee` (`emp_number`) ON DELETE CASCADE,
  CONSTRAINT `fk_emp_break_attendance` FOREIGN KEY (`attendance_id`) REFERENCES `ohrm_attendance_record` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_emp_break_config` FOREIGN KEY (`break_config_id`) REFERENCES `ohrm_break_configuration` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
