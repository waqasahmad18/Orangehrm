<?php
/**
 * OrangeHRM is a comprehensive Human Resource Management (HRM) System that captures
 * all the essential functionalities required for any enterprise.
 * Copyright (C) 2006 OrangeHRM Inc., http://www.orangehrm.com
 *
 * OrangeHRM is free software: you can redistribute it and/or modify it under the terms of
 * the GNU General Public License as published by the Free Software Foundation, either
 * version 3 of the License, or (at your option) any later version.
 *
 * OrangeHRM is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
 * without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 * See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along with OrangeHRM.
 * If not, see <https://www.gnu.org/licenses/>.
 */

namespace OrangeHRM\Attendance\Service;

use DateTime;
use Exception;
use OrangeHRM\Attendance\Dao\EmployeeBreakDao;
use OrangeHRM\Attendance\Dao\BreakConfigurationDao;
use OrangeHRM\Attendance\Dao\AttendanceDao;
use OrangeHRM\Attendance\Dto\EmployeeBreakSearchFilterParams;
use OrangeHRM\Entity\EmployeeBreak;
use OrangeHRM\Entity\BreakConfiguration;
use OrangeHRM\Entity\AttendanceRecord;

class EmployeeBreakService
{
    /**
     * @var EmployeeBreakDao|null
     */
    private ?EmployeeBreakDao $employeeBreakDao = null;

    /**
     * @var BreakConfigurationDao|null
     */
    private ?BreakConfigurationDao $breakConfigurationDao = null;

    /**
     * @var AttendanceDao|null
     */
    private ?AttendanceDao $attendanceDao = null;

    /**
     * @return EmployeeBreakDao
     */
    public function getEmployeeBreakDao(): EmployeeBreakDao
    {
        if (!$this->employeeBreakDao instanceof EmployeeBreakDao) {
            $this->employeeBreakDao = new EmployeeBreakDao();
        }
        return $this->employeeBreakDao;
    }

    /**
     * @return BreakConfigurationDao
     */
    public function getBreakConfigurationDao(): BreakConfigurationDao
    {
        if (!$this->breakConfigurationDao instanceof BreakConfigurationDao) {
            $this->breakConfigurationDao = new BreakConfigurationDao();
        }
        return $this->breakConfigurationDao;
    }

    /**
     * @return AttendanceDao
     */
    public function getAttendanceDao(): AttendanceDao
    {
        if (!$this->attendanceDao instanceof AttendanceDao) {
            $this->attendanceDao = new AttendanceDao();
        }
        return $this->attendanceDao;
    }

    /**
     * @param int $empNumber
     * @param int $breakConfigId
     * @return EmployeeBreak
     * @throws Exception
     */
    public function startBreak(int $empNumber, int $breakConfigId): EmployeeBreak
    {
        // Check if employee has punched in today
        $latestAttendance = $this->getAttendanceDao()->getLatestAttendanceRecordByEmployeeNumber($empNumber);
        if (!$latestAttendance || !is_null($latestAttendance->getPunchOutUtcTime())) {
            throw new Exception('Employee must punch in before starting a break');
        }

        // Check if there's already an active break
        $activeBreak = $this->getEmployeeBreakDao()->getActiveBreakByEmpNumber($empNumber);
        if ($activeBreak) {
            throw new Exception('Employee already has an active break');
        }

        // Get break configuration
        $breakConfig = $this->getBreakConfigurationDao()->getBreakConfigurationById($breakConfigId);
        if (!$breakConfig || !$breakConfig->isActive()) {
            throw new Exception('Invalid break configuration');
        }

        // Create new break
        $employeeBreak = new EmployeeBreak();
        $employee = $latestAttendance->getEmployee();
        $employeeBreak->setEmployee($employee);
        $employeeBreak->setAttendanceRecord($latestAttendance);
        $employeeBreak->setBreakConfiguration($breakConfig);
        $employeeBreak->setBreakStartTime(new DateTime());
        $employeeBreak->setDate(new DateTime());
        $employeeBreak->setStatus(EmployeeBreak::STATUS_ACTIVE);
        $employeeBreak->setExceededSeconds(0);

        return $this->getEmployeeBreakDao()->saveEmployeeBreak($employeeBreak);
    }

    /**
     * @param int $empNumber
     * @return EmployeeBreak
     * @throws Exception
     */
    public function endBreak(int $empNumber): EmployeeBreak
    {
        $activeBreak = $this->getEmployeeBreakDao()->getActiveBreakByEmpNumber($empNumber);
        if (!$activeBreak) {
            throw new Exception('No active break found');
        }

        $endTime = new DateTime();
        $activeBreak->setBreakEndTime($endTime);
        $activeBreak->setStatus(EmployeeBreak::STATUS_COMPLETED);

        // Calculate duration
        $startTime = $activeBreak->getBreakStartTime();
        $durationSeconds = $endTime->getTimestamp() - $startTime->getTimestamp();
        $activeBreak->setDurationSeconds($durationSeconds);

        // Calculate exceeded time
        $maxDurationMinutes = $activeBreak->getBreakConfiguration()->getMaxDurationMinutes();
        $maxDurationSeconds = $maxDurationMinutes * 60;
        $exceededSeconds = max(0, $durationSeconds - $maxDurationSeconds);
        $activeBreak->setExceededSeconds($exceededSeconds);

        // Explicitly save the break with proper error handling
        $savedBreak = $this->getEmployeeBreakDao()->saveEmployeeBreak($activeBreak);
        
        // Verify the break was actually saved
        if (!$savedBreak || $savedBreak->getStatus() !== EmployeeBreak::STATUS_COMPLETED) {
            throw new Exception('Failed to save break end time to database');
        }

        return $savedBreak;
    }

    /**
     * @param int $empNumber
     * @return EmployeeBreak|null
     */
    public function getActiveBreak(int $empNumber): ?EmployeeBreak
    {
        return $this->getEmployeeBreakDao()->getActiveBreakByEmpNumber($empNumber);
    }

    /**
     * @param int $empNumber
     * @return bool
     */
    public function canStartBreak(int $empNumber): bool
    {
        // Check if punched in
        $latestAttendance = $this->getAttendanceDao()->getLatestAttendanceRecordByEmployeeNumber($empNumber);
        if (!$latestAttendance || !is_null($latestAttendance->getPunchOutUtcTime())) {
            return false;
        }

        // Check if no active break
        $activeBreak = $this->getEmployeeBreakDao()->getActiveBreakByEmpNumber($empNumber);
        return is_null($activeBreak);
    }

    /**
     * @param int $empNumber
     * @return void
     * @throws Exception
     */
    public function endActiveBreakOnPunchOut(int $empNumber): void
    {
        $activeBreak = $this->getEmployeeBreakDao()->getActiveBreakByEmpNumber($empNumber);
        if ($activeBreak) {
            $this->endBreak($empNumber);
        }
    }

    /**
     * @param int $empNumber
     * @param DateTime $date
     * @return array
     */
    public function getEmployeeDailyBreaks(int $empNumber, DateTime $date): array
    {
        return $this->getEmployeeBreakDao()->getEmployeeBreaksByDate($empNumber, $date);
    }

    /**
     * @param EmployeeBreakSearchFilterParams $filterParams
     * @return array
     */
    public function getEmployeeBreaks(EmployeeBreakSearchFilterParams $filterParams): array
    {
        return $this->getEmployeeBreakDao()->getEmployeeBreaks($filterParams);
    }

    /**
     * @param EmployeeBreakSearchFilterParams $filterParams
     * @return int
     */
    public function getEmployeeBreaksCount(EmployeeBreakSearchFilterParams $filterParams): int
    {
        return $this->getEmployeeBreakDao()->getEmployeeBreaksCount($filterParams);
    }

    /**
     * @return BreakConfiguration[]
     */
    public function getAllActiveBreakConfigurations(): array
    {
        return $this->getBreakConfigurationDao()->getAllActiveBreakConfigurations();
    }

    /**
     * @param DateTime $date
     * @return array
     */
    public function getDailyBreakReport(DateTime $date): array
    {
        return $this->getEmployeeBreakDao()->getDailyBreakReport($date);
    }

    /**
     * @param int $empNumber
     * @param DateTime $fromDate
     * @param DateTime $toDate
     * @return array
     */
    public function getEmployeeBreakSummary(int $empNumber, DateTime $fromDate, DateTime $toDate): array
    {
        $filterParams = new EmployeeBreakSearchFilterParams();
        $filterParams->setEmpNumber($empNumber);
        $filterParams->setFromDate($fromDate);
        $filterParams->setToDate($toDate);
        $filterParams->setStatus(EmployeeBreak::STATUS_COMPLETED);

        $breaks = $this->getEmployeeBreaks($filterParams);

        $summary = [];
        foreach ($breaks as $break) {
            $dateKey = $break->getDate()->format('Y-m-d');
            if (!isset($summary[$dateKey])) {
                $summary[$dateKey] = [
                    'date' => $dateKey,
                    'totalBreaks' => 0,
                    'totalDuration' => 0,
                    'breaks' => []
                ];
            }

            $summary[$dateKey]['totalBreaks']++;
            $summary[$dateKey]['totalDuration'] += $break->getDurationSeconds() ?? 0;
            $summary[$dateKey]['breaks'][] = [
                'breakName' => $break->getBreakConfiguration()->getName(),
                'startTime' => $break->getBreakStartTime()->format('H:i:s'),
                'endTime' => $break->getBreakEndTime()?->format('H:i:s'),
                'duration' => $break->getDurationSeconds()
            ];
        }

        return array_values($summary);
    }
}
