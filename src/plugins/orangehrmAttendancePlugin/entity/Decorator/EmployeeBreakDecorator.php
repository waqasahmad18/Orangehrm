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

namespace OrangeHRM\Entity\Decorator;

use OrangeHRM\Core\Traits\ORM\EntityManagerHelperTrait;
use OrangeHRM\Entity\Decorator\DecoratorTrait;
use OrangeHRM\Entity\EmployeeBreak;

class EmployeeBreakDecorator
{
    use EntityManagerHelperTrait;
    use DecoratorTrait;

    /**
     * @var EmployeeBreak
     */
    protected EmployeeBreak $employeeBreak;

    /**
     * @param EmployeeBreak $employeeBreak
     */
    public function __construct(EmployeeBreak $employeeBreak)
    {
        $this->employeeBreak = $employeeBreak;
    }

    /**
     * @return EmployeeBreak
     */
    protected function getEmployeeBreak(): EmployeeBreak
    {
        return $this->employeeBreak;
    }

    /**
     * @return string|null
     */
    public function getBreakStartTime(): ?string
    {
        $dateTime = $this->getEmployeeBreak()->getBreakStartTime();
        return $dateTime ? $dateTime->format('c') : null; // ISO 8601 format
    }

    /**
     * @return string|null
     */
    public function getBreakEndTime(): ?string
    {
        $dateTime = $this->getEmployeeBreak()->getBreakEndTime();
        return $dateTime ? $dateTime->format('c') : null; // ISO 8601 format
    }

    /**
     * @return string|null
     */
    public function getDate(): ?string
    {
        $dateTime = $this->getEmployeeBreak()->getDate();
        return $dateTime ? $dateTime->format('Y-m-d') : null;
    }
}
