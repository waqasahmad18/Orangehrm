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

namespace OrangeHRM\Attendance\Dao;

use OrangeHRM\Core\Dao\BaseDao;
use OrangeHRM\Entity\BreakConfiguration;

class BreakConfigurationDao extends BaseDao
{
    /**
     * @param int $id
     * @return BreakConfiguration|null
     */
    public function getBreakConfigurationById(int $id): ?BreakConfiguration
    {
        return $this->getRepository(BreakConfiguration::class)->find($id);
    }

    /**
     * @param string $breakType
     * @return BreakConfiguration|null
     */
    public function getBreakConfigurationByType(string $breakType): ?BreakConfiguration
    {
        return $this->getRepository(BreakConfiguration::class)->findOneBy([
            'breakType' => $breakType,
            'isActive' => true
        ]);
    }

    /**
     * @return BreakConfiguration[]
     */
    public function getAllActiveBreakConfigurations(): array
    {
        return $this->getRepository(BreakConfiguration::class)->findBy([
            'isActive' => true
        ]);
    }

    /**
     * @param BreakConfiguration $breakConfiguration
     * @return BreakConfiguration
     */
    public function saveBreakConfiguration(BreakConfiguration $breakConfiguration): BreakConfiguration
    {
        $this->persist($breakConfiguration);
        return $breakConfiguration;
    }

    /**
     * @param int $id
     * @return bool
     */
    public function deleteBreakConfiguration(int $id): bool
    {
        $breakConfiguration = $this->getBreakConfigurationById($id);
        if ($breakConfiguration) {
            $this->remove($breakConfiguration);
            return true;
        }
        return false;
    }
}
