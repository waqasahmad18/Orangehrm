-- Add missing translation keys for Break functionality

-- Insert language strings for break-related translations
INSERT INTO ohrm_i18n_lang_string (unit_id, group_id, value, note, version) VALUES
('break_name', 17, 'Break Name', 'Column header for break name in break records table', '5.7.0'),
('start_time', 17, 'Start Time', 'Column header for start time in break records table', '5.7.0'),
('end_time', 17, 'End Time', 'Column header for end time in break records table', '5.7.0'),
('duration', 17, 'Duration', 'Column header for duration in break records table', '5.7.0')
ON DUPLICATE KEY UPDATE value=VALUES(value), note=VALUES(note);

-- Get the lang_string IDs
SET @break_name_id = (SELECT id FROM ohrm_i18n_lang_string WHERE unit_id = 'break_name');
SET @start_time_id = (SELECT id FROM ohrm_i18n_lang_string WHERE unit_id = 'start_time');
SET @end_time_id = (SELECT id FROM ohrm_i18n_lang_string WHERE unit_id = 'end_time');
SET @duration_id = (SELECT id FROM ohrm_i18n_lang_string WHERE unit_id = 'duration');

-- Get language ID for English (en_US)
SET @lang_id = (SELECT id FROM ohrm_i18n_language WHERE code = 'en_US');

-- Insert English translations
INSERT INTO ohrm_i18n_translate (lang_string_id, language_id, value, customized) VALUES
(@break_name_id, @lang_id, 'Break Name', 0),
(@start_time_id, @lang_id, 'Start Time', 0),
(@end_time_id, @lang_id, 'End Time', 0),
(@duration_id, @lang_id, 'Duration', 0)
ON DUPLICATE KEY UPDATE value=VALUES(value);
