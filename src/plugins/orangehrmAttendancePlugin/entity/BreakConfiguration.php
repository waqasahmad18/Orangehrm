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

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ohrm_break_configuration")
 * @ORM\Entity
 */
class BreakConfiguration
{
    public const BREAK_TYPE_DINNER = 'dinner';
    public const BREAK_TYPE_PRAYER = 'prayer';

    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private int $id;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=100)
     */
    private string $name;

    /**
     * @var string
     *
     * @ORM\Column(name="break_type", type="string", length=50)
     */
    private string $breakType;

    /**
     * @var int
     *
     * @ORM\Column(name="max_duration_minutes", type="integer")
     */
    private int $maxDurationMinutes;

    /**
     * @var bool
     *
     * @ORM\Column(name="is_active", type="boolean")
     */
    private bool $isActive = true;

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
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getBreakType(): string
    {
        return $this->breakType;
    }

    /**
     * @param string $breakType
     */
    public function setBreakType(string $breakType): void
    {
        $this->breakType = $breakType;
    }

    /**
     * @return int
     */
    public function getMaxDurationMinutes(): int
    {
        return $this->maxDurationMinutes;
    }

    /**
     * @param int $maxDurationMinutes
     */
    public function setMaxDurationMinutes(int $maxDurationMinutes): void
    {
        $this->maxDurationMinutes = $maxDurationMinutes;
    }

    /**
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->isActive;
    }

    /**
     * @param bool $isActive
     */
    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }
}
