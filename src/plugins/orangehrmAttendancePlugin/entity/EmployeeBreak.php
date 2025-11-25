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

namespace OrangeHRM\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ohrm_employee_break")
 * @ORM\Entity
 */
class EmployeeBreak
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';

    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private int $id;

    /**
     * @var Employee
     *
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\Employee")
     * @ORM\JoinColumn(name="emp_number", referencedColumnName="emp_number")
     */
    private Employee $employee;

    /**
     * @var AttendanceRecord|null
     *
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\AttendanceRecord")
     * @ORM\JoinColumn(name="attendance_id", referencedColumnName="id", nullable=true)
     */
    private ?AttendanceRecord $attendanceRecord = null;

    /**
     * @var BreakConfiguration
     *
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\BreakConfiguration")
     * @ORM\JoinColumn(name="break_config_id", referencedColumnName="id")
     */
    private BreakConfiguration $breakConfiguration;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="break_start_time", type="datetime")
     */
    private DateTime $breakStartTime;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="break_end_time", type="datetime", nullable=true)
     */
    private ?DateTime $breakEndTime = null;

    /**
     * @var int|null
     *
     * @ORM\Column(name="duration_seconds", type="integer", nullable=true)
     */
    private ?int $durationSeconds = null;

    /**
     * @var int
     *
     * @ORM\Column(name="exceeded_seconds", type="integer")
     */
    private int $exceededSeconds = 0;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="date", type="date")
     */
    private DateTime $date;

    /**
     * @var string
     *
     * @ORM\Column(name="status", type="string", length=20)
     */
    private string $status = self::STATUS_ACTIVE;

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @param int $id
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @return Employee
     */
    public function getEmployee(): Employee
    {
        return $this->employee;
    }

    /**
     * @param Employee $employee
     */
    public function setEmployee(Employee $employee): void
    {
        $this->employee = $employee;
    }

    /**
     * @return AttendanceRecord|null
     */
    public function getAttendanceRecord(): ?AttendanceRecord
    {
        return $this->attendanceRecord;
    }

    /**
     * @param AttendanceRecord|null $attendanceRecord
     */
    public function setAttendanceRecord(?AttendanceRecord $attendanceRecord): void
    {
        $this->attendanceRecord = $attendanceRecord;
    }

    /**
     * @return BreakConfiguration
     */
    public function getBreakConfiguration(): BreakConfiguration
    {
        return $this->breakConfiguration;
    }

    /**
     * @param BreakConfiguration $breakConfiguration
     */
    public function setBreakConfiguration(BreakConfiguration $breakConfiguration): void
    {
        $this->breakConfiguration = $breakConfiguration;
    }

    /**
     * @return DateTime
     */
    public function getBreakStartTime(): DateTime
    {
        return $this->breakStartTime;
    }

    /**
     * @param DateTime $breakStartTime
     */
    public function setBreakStartTime(DateTime $breakStartTime): void
    {
        $this->breakStartTime = $breakStartTime;
    }

    /**
     * @return DateTime|null
     */
    public function getBreakEndTime(): ?DateTime
    {
        return $this->breakEndTime;
    }

    /**
     * @param DateTime|null $breakEndTime
     */
    public function setBreakEndTime(?DateTime $breakEndTime): void
    {
        $this->breakEndTime = $breakEndTime;
    }

    /**
     * @return int|null
     */
    public function getDurationSeconds(): ?int
    {
        return $this->durationSeconds;
    }

    /**
     * @param int|null $durationSeconds
     */
    public function setDurationSeconds(?int $durationSeconds): void
    {
        $this->durationSeconds = $durationSeconds;
    }

    /**
     * @return int
     */
    public function getExceededSeconds(): int
    {
        return $this->exceededSeconds;
    }

    /**
     * @param int $exceededSeconds
     */
    public function setExceededSeconds(int $exceededSeconds): void
    {
        $this->exceededSeconds = $exceededSeconds;
    }

    /**
     * @return DateTime
     */
    public function getDate(): DateTime
    {
        return $this->date;
    }

    /**
     * @param DateTime $date
     */
    public function setDate(DateTime $date): void
    {
        $this->date = $date;
    }

    /**
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @param string $status
     */
    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}
