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

use DateTime;
use OrangeHRM\Core\Dao\BaseDao;
use OrangeHRM\Entity\EmployeeBreak;
use OrangeHRM\ORM\Paginator;
use OrangeHRM\Attendance\Dto\EmployeeBreakSearchFilterParams;

class EmployeeBreakDao extends BaseDao
{
    /**
     * @param int $id
     * @return EmployeeBreak|null
     */
    public function getEmployeeBreakById(int $id): ?EmployeeBreak
    {
        return $this->getRepository(EmployeeBreak::class)->find($id);
    }

    /**
     * @param int $empNumber
     * @return EmployeeBreak|null
     */
    public function getActiveBreakByEmpNumber(int $empNumber): ?EmployeeBreak
    {
        $qb = $this->createQueryBuilder(EmployeeBreak::class, 'eb');
        $qb->andWhere('IDENTITY(eb.employee) = :empNumber')
            ->setParameter('empNumber', $empNumber)
            ->andWhere('eb.status = :status')
            ->setParameter('status', EmployeeBreak::STATUS_ACTIVE)
            ->setMaxResults(1);
        $results = $qb->getQuery()->execute();
        return $results[0] ?? null;
    }

    /**
     * @param int $empNumber
     * @param DateTime $date
     * @return EmployeeBreak[]
     */
    public function getEmployeeBreaksByDate(int $empNumber, DateTime $date): array
    {
        $qb = $this->createQueryBuilder(EmployeeBreak::class, 'eb');
        $qb->andWhere('IDENTITY(eb.employee) = :empNumber')
            ->setParameter('empNumber', $empNumber)
            ->andWhere($qb->expr()->eq('eb.date', ':date'))
            ->setParameter('date', $date)
            ->orderBy('eb.breakStartTime', 'ASC');

        return $qb->getQuery()->execute();
    }

    /**
     * @param EmployeeBreakSearchFilterParams $filterParams
     * @return EmployeeBreak[]
     */
    public function getEmployeeBreaks(EmployeeBreakSearchFilterParams $filterParams): array
    {
        $paginator = $this->getEmployeeBreaksPaginator($filterParams);
        return $paginator->getQuery()->execute();
    }

    /**
     * @param EmployeeBreakSearchFilterParams $filterParams
     * @return Paginator
     */
    private function getEmployeeBreaksPaginator(EmployeeBreakSearchFilterParams $filterParams): Paginator
    {
        $qb = $this->createQueryBuilder(EmployeeBreak::class, 'eb');
        $qb->leftJoin('eb.employee', 'e')
            ->leftJoin('eb.breakConfiguration', 'bc');

        if (!is_null($filterParams->getEmpNumber())) {
            $qb->andWhere('IDENTITY(eb.employee) = :empNumber')
                ->setParameter('empNumber', $filterParams->getEmpNumber());
        }

        if (!is_null($filterParams->getFromDate())) {
            $qb->andWhere($qb->expr()->gte('eb.date', ':fromDate'))
                ->setParameter('fromDate', $filterParams->getFromDate());
        }

        if (!is_null($filterParams->getToDate())) {
            $qb->andWhere($qb->expr()->lte('eb.date', ':toDate'))
                ->setParameter('toDate', $filterParams->getToDate());
        }

        if (!is_null($filterParams->getStatus())) {
            $qb->andWhere('eb.status = :status')
                ->setParameter('status', $filterParams->getStatus());
        }

        if (!is_null($filterParams->getBreakConfigId())) {
            $qb->andWhere('eb.breakConfiguration = :breakConfigId')
                ->setParameter('breakConfigId', $filterParams->getBreakConfigId());
        }

        $qb->orderBy('eb.date', 'DESC')
            ->addOrderBy('eb.breakStartTime', 'DESC');

        return $this->getPaginator($qb);
    }

    /**
     * @param EmployeeBreakSearchFilterParams $filterParams
     * @return int
     */
    public function getEmployeeBreaksCount(EmployeeBreakSearchFilterParams $filterParams): int
    {
        return $this->getEmployeeBreaksPaginator($filterParams)->count();
    }

    /**
     * @param EmployeeBreak $employeeBreak
     * @return EmployeeBreak
     * @throws \Exception
     */
    public function saveEmployeeBreak(EmployeeBreak $employeeBreak): EmployeeBreak
    {
        try {
            $this->persist($employeeBreak);
            // Ensure the entity is properly refreshed with database state
            $this->getEntityManager()->refresh($employeeBreak);
        } catch (\Exception $e) {
            // Log the error and re-throw with more context
            error_log('Failed to save EmployeeBreak: ' . $e->getMessage());
            throw new \Exception('Database error while saving employee break: ' . $e->getMessage());
        }
        return $employeeBreak;
    }

    /**
     * @param int $id
     * @return bool
     */
    public function deleteEmployeeBreak(int $id): bool
    {
        $employeeBreak = $this->getEmployeeBreakById($id);
        if ($employeeBreak) {
            $this->remove($employeeBreak);
            return true;
        }
        return false;
    }

    /**
     * @param DateTime $date
     * @return array
     */
    public function getDailyBreakReport(DateTime $date): array
    {
        $qb = $this->createQueryBuilder(EmployeeBreak::class, 'eb');
        $qb->select(
            'IDENTITY(eb.employee) as empNumber',
            'e.firstName',
            'e.lastName',
            'e.employeeId',
            'bc.name as breakName',
            'bc.breakType',
            'bc.maxDurationMinutes',
            'eb.breakStartTime',
            'eb.breakEndTime',
            'eb.durationSeconds',
            'eb.exceededSeconds',
            'eb.status'
        )
            ->leftJoin('eb.employee', 'e')
            ->leftJoin('eb.breakConfiguration', 'bc')
            ->andWhere($qb->expr()->eq('eb.date', ':date'))
            ->setParameter('date', $date)
            ->orderBy('e.employeeId', 'ASC')
            ->addOrderBy('eb.breakStartTime', 'ASC');

        return $qb->getQuery()->getArrayResult();
    }
}
