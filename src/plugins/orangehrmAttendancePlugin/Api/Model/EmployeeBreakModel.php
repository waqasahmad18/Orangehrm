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

namespace OrangeHRM\Attendance\Api\Model;

use OrangeHRM\Core\Api\V2\Serializer\ModelTrait;
use OrangeHRM\Core\Api\V2\Serializer\Normalizable;
use OrangeHRM\Entity\EmployeeBreak;

/**
 * @OA\Schema(
 *     schema="Attendance-EmployeeBreakModel",
 *     type="object",
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="empNumber", type="integer"),
 *     @OA\Property(property="breakName", type="string"),
 *     @OA\Property(property="breakType", type="string"),
 *     @OA\Property(property="maxDurationMinutes", type="integer"),
 *     @OA\Property(property="breakStartTime", type="string", format="date-time"),
 *     @OA\Property(property="breakEndTime", type="string", format="date-time"),
 *     @OA\Property(property="durationSeconds", type="integer"),
 *     @OA\Property(property="exceededSeconds", type="integer"),
 *     @OA\Property(property="date", type="string", format="date"),
 *     @OA\Property(property="status", type="string")
 * )
 */
class EmployeeBreakModel implements Normalizable
{
    use ModelTrait;

    public function __construct(?EmployeeBreak $employeeBreak)
    {
        $this->setEntity($employeeBreak);
        $this->setFilters(
            [
                'id',
                ['getEmployee', 'getEmpNumber'],
                ['getBreakConfiguration', 'getName'],
                ['getBreakConfiguration', 'getBreakType'],
                ['getBreakConfiguration', 'getMaxDurationMinutes'],
                'breakStartTime',
                'breakEndTime',
                'durationSeconds',
                'exceededSeconds',
                'date',
                'status'
            ]
        );
        $this->setAttributeNames(
            [
                'id',
                'empNumber',
                'breakName',
                'breakType',
                'maxDurationMinutes',
                'breakStartTime',
                'breakEndTime',
                'durationSeconds',
                'exceededSeconds',
                'date',
                'status'
            ]
        );
    }
}
