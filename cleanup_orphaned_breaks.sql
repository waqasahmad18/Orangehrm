-- ========================================================
-- One-Time Cleanup Script for Orphaned Active Breaks
-- ========================================================
-- Purpose: Fix breaks that are still marked as 'active' but 
--          should have been ended (missing break_end_time)
-- Run Date: 2025-11-24
-- 
-- IMPORTANT: Review results before executing UPDATE!
-- ========================================================

-- Step 1: Review orphaned active breaks (no end time set)
SELECT 
    eb.id,
    eb.emp_number,
    CONCAT(e.emp_firstname, ' ', e.emp_lastname) AS employee_name,
    bc.name AS break_name,
    eb.break_start_time,
    eb.break_end_time,
    eb.status,
    eb.date,
    TIMESTAMPDIFF(SECOND, eb.break_start_time, NOW()) AS seconds_elapsed
FROM ohrm_employee_break eb
JOIN hs_hr_employee e ON eb.emp_number = e.emp_number
JOIN ohrm_break_configuration bc ON eb.break_config_id = bc.id
WHERE eb.status = 'active'
  AND eb.break_end_time IS NULL
  AND eb.date < CURDATE()  -- Only old breaks from previous days
ORDER BY eb.break_start_time DESC;

-- Step 2: Count how many records will be affected
SELECT COUNT(*) AS orphaned_breaks_count
FROM ohrm_employee_break
WHERE status = 'active'
  AND break_end_time IS NULL
  AND date < CURDATE();

-- ========================================================
-- Step 3: EXECUTE CLEANUP (Uncomment to run)
-- ========================================================
-- This will:
-- 1. Set break_end_time to break_start_time + max_duration_minutes
-- 2. Calculate duration_seconds based on max allowed duration
-- 3. Set exceeded_seconds to 0 (assuming normal completion)
-- 4. Update status to 'completed'
-- ========================================================

/*
UPDATE ohrm_employee_break eb
JOIN ohrm_break_configuration bc ON eb.break_config_id = bc.id
SET 
    eb.break_end_time = DATE_ADD(eb.break_start_time, INTERVAL bc.max_duration_minutes MINUTE),
    eb.duration_seconds = bc.max_duration_minutes * 60,
    eb.exceeded_seconds = 0,
    eb.status = 'completed'
WHERE eb.status = 'active'
  AND eb.break_end_time IS NULL
  AND eb.date < CURDATE();
*/

-- ========================================================
-- Step 4: Verify cleanup results (run after UPDATE)
-- ========================================================
/*
SELECT 
    eb.id,
    eb.emp_number,
    bc.name AS break_name,
    eb.break_start_time,
    eb.break_end_time,
    eb.duration_seconds,
    eb.status,
    eb.date
FROM ohrm_employee_break eb
JOIN ohrm_break_configuration bc ON eb.break_config_id = bc.id
WHERE eb.date < CURDATE()
  AND eb.status = 'completed'
  AND eb.break_end_time IS NOT NULL
ORDER BY eb.date DESC, eb.break_start_time DESC
LIMIT 20;
*/

-- ========================================================
-- Optional: Fix today's active breaks that are stuck
-- (Use with caution - may interrupt legitimate active breaks)
-- ========================================================
/*
UPDATE ohrm_employee_break eb
JOIN ohrm_break_configuration bc ON eb.break_config_id = bc.id
SET 
    eb.break_end_time = NOW(),
    eb.duration_seconds = TIMESTAMPDIFF(SECOND, eb.break_start_time, NOW()),
    eb.exceeded_seconds = GREATEST(0, TIMESTAMPDIFF(SECOND, eb.break_start_time, NOW()) - (bc.max_duration_minutes * 60)),
    eb.status = 'completed'
WHERE eb.status = 'active'
  AND eb.break_end_time IS NULL
  AND eb.date = CURDATE()
  AND TIMESTAMPDIFF(MINUTE, eb.break_start_time, NOW()) > (bc.max_duration_minutes + 5);  -- Only breaks exceeding max duration by 5+ minutes
*/
