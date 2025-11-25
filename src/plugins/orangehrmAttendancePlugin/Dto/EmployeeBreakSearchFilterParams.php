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

namespace OrangeHRM\Attendance\Dto;

use DateTime;
use OrangeHRM\Core\Dto\FilterParams;

class EmployeeBreakSearchFilterParams extends FilterParams
{
    /**
     * @var int|null
     */
    private ?int $empNumber = null;

    /**
     * @var DateTime|null
     */
    private ?DateTime $fromDate = null;

    /**
     * @var DateTime|null
     */
    private ?DateTime $toDate = null;

    /**
     * @var string|null
     */
    private ?string $status = null;

    /**
     * @var int|null
     */
    private ?int $breakConfigId = null;

    public function __construct()
    {
        $this->setSortField('eb.date');
        $this->setSortOrder('DESC');
    }

    /**
     * @return int|null
     */
    public function getEmpNumber(): ?int
    {
        return $this->empNumber;
    }

    /**
     * @param int|null $empNumber
     */
    public function setEmpNumber(?int $empNumber): void
    {
        $this->empNumber = $empNumber;
    }

    /**
     * @return DateTime|null
     */
    public function getFromDate(): ?DateTime
    {
        return $this->fromDate;
    }

    /**
     * @param DateTime|null $fromDate
     */
    public function setFromDate(?DateTime $fromDate): void
    {
        $this->fromDate = $fromDate;
    }

    /**
     * @return DateTime|null
     */
    public function getToDate(): ?DateTime
    {
        return $this->toDate;
    }

    /**
     * @param DateTime|null $toDate
     */
    public function setToDate(?DateTime $toDate): void
    {
        $this->toDate = $toDate;
    }

    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    /**
     * @return int|null
     */
    public function getBreakConfigId(): ?int
    {
        return $this->breakConfigId;
    }

    /**
     * @param int|null $breakConfigId
     */
    public function setBreakConfigId(?int $breakConfigId): void
    {
        $this->breakConfigId = $breakConfigId;
    }
}
