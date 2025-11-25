-- Add Break API Permissions for OrangeHRM

-- Insert data groups for break APIs
INSERT INTO ohrm_data_group (name, description, can_read, can_create, can_update, can_delete) VALUES
('apiv2_attendance_break_configurations', 'API-v2 Attendance - Break Configurations List', 1, 0, 0, 0),
('apiv2_attendance_start_break', 'API-v2 Attendance - Start Employee Break', 0, 1, 0, 0),
('apiv2_attendance_end_break', 'API-v2 Attendance - End Employee Break', 0, 1, 0, 0),
('apiv2_attendance_active_break', 'API-v2 Attendance - Get Active Employee Break', 1, 0, 0, 0),
('apiv2_attendance_employee_breaks_report', 'API-v2 Attendance - Employee Breaks Report', 1, 0, 0, 0)
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Get IDs
SET @module_id = (SELECT id FROM ohrm_module WHERE name = 'attendance');
SET @dg_break_config = (SELECT id FROM ohrm_data_group WHERE name = 'apiv2_attendance_break_configurations');
SET @dg_start_break = (SELECT id FROM ohrm_data_group WHERE name = 'apiv2_attendance_start_break');
SET @dg_end_break = (SELECT id FROM ohrm_data_group WHERE name = 'apiv2_attendance_end_break');
SET @dg_active_break = (SELECT id FROM ohrm_data_group WHERE name = 'apiv2_attendance_active_break');
SET @dg_breaks_report = (SELECT id FROM ohrm_data_group WHERE name = 'apiv2_attendance_employee_breaks_report');

-- Get user role IDs
SET @admin_role = (SELECT id FROM ohrm_user_role WHERE name = 'Admin');
SET @ess_role = (SELECT id FROM ohrm_user_role WHERE name = 'ESS');

-- Insert API permissions
INSERT INTO ohrm_api_permission (module_id, data_group_id, api_name) VALUES
(@module_id, @dg_break_config, 'OrangeHRM\\Attendance\\Api\\BreakConfigurationListAPI'),
(@module_id, @dg_start_break, 'OrangeHRM\\Attendance\\Api\\StartBreakAPI'),
(@module_id, @dg_end_break, 'OrangeHRM\\Attendance\\Api\\EndBreakAPI'),
(@module_id, @dg_active_break, 'OrangeHRM\\Attendance\\Api\\ActiveBreakAPI'),
(@module_id, @dg_breaks_report, 'OrangeHRM\\Attendance\\Api\\EmployeeBreaksReportAPI')
ON DUPLICATE KEY UPDATE api_name=VALUES(api_name);

-- Insert data group permissions for Admin role
INSERT INTO ohrm_user_role_data_group (data_group_id, user_role_id, can_read, can_create, can_update, can_delete, self) VALUES
(@dg_break_config, @admin_role, 1, 0, 0, 0, 0),
(@dg_start_break, @admin_role, 0, 1, 0, 0, 1),
(@dg_end_break, @admin_role, 0, 1, 0, 0, 1),
(@dg_active_break, @admin_role, 1, 0, 0, 0, 1),
(@dg_breaks_report, @admin_role, 1, 0, 0, 0, 0)
ON DUPLICATE KEY UPDATE can_read=VALUES(can_read), can_create=VALUES(can_create), can_update=VALUES(can_update), can_delete=VALUES(can_delete);

-- Insert data group permissions for ESS role
INSERT INTO ohrm_user_role_data_group (data_group_id, user_role_id, can_read, can_create, can_update, can_delete, self) VALUES
(@dg_break_config, @ess_role, 1, 0, 0, 0, 0),
(@dg_start_break, @ess_role, 0, 1, 0, 0, 1),
(@dg_end_break, @ess_role, 0, 1, 0, 0, 1),
(@dg_active_break, @ess_role, 1, 0, 0, 0, 1),
(@dg_breaks_report, @ess_role, 1, 0, 0, 0, 1)
ON DUPLICATE KEY UPDATE can_read=VALUES(can_read), can_create=VALUES(can_create), can_update=VALUES(can_update), can_delete=VALUES(can_delete);
