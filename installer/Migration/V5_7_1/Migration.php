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

namespace OrangeHRM\Installer\Migration\V5_7_1;

use Doctrine\DBAL\Types\Types;
use OrangeHRM\Installer\Util\V1\AbstractMigration;

class Migration extends AbstractMigration
{
    /**
     * @inheritDoc
     */
    public function up(): void
    {
        if (!$this->getSchemaManager()->tablesExist(['ohrm_break_configuration'])) {
            $this->createBreakConfigurationTable();
        }
        
        if (!$this->getSchemaManager()->tablesExist(['ohrm_employee_break'])) {
            $this->createEmployeeBreakTable();
        }
        
        $this->insertDefaultBreakTypes();
    }

    /**
     * @inheritDoc
     */
    public function getVersion(): string
    {
        return '5.7.1';
    }

    /**
     * Create ohrm_break_configuration table
     */
    private function createBreakConfigurationTable(): void
    {
        $table = $this->getSchemaHelper()->createTable('ohrm_break_configuration');
        $table->addColumn('id', Types::INTEGER, ['Autoincrement' => true]);
        $table->addColumn('name', Types::STRING, ['Length' => 100]);
        $table->addColumn('break_type', Types::STRING, ['Length' => 50]);
        $table->addColumn('max_duration_minutes', Types::INTEGER);
        $table->addColumn('is_active', Types::BOOLEAN, ['Default' => true]);
        $table->setPrimaryKey(['id']);
        $this->getSchemaManager()->createTable($table);
    }

    /**
     * Create ohrm_employee_break table
     */
    private function createEmployeeBreakTable(): void
    {
        $table = $this->getSchemaHelper()->createTable('ohrm_employee_break');
        $table->addColumn('id', Types::INTEGER, ['Autoincrement' => true]);
        $table->addColumn('emp_number', Types::INTEGER);
        $table->addColumn('attendance_id', Types::INTEGER, ['Notnull' => false]);
        $table->addColumn('break_config_id', Types::INTEGER);
        $table->addColumn('break_start_time', Types::DATETIME_MUTABLE);
        $table->addColumn('break_end_time', Types::DATETIME_MUTABLE, ['Notnull' => false]);
        $table->addColumn('duration_seconds', Types::INTEGER, ['Notnull' => false]);
        $table->addColumn('exceeded_seconds', Types::INTEGER, ['Default' => 0]);
        $table->addColumn('date', Types::DATE_MUTABLE);
        $table->addColumn('status', Types::STRING, ['Length' => 20, 'Default' => 'active']);
        $table->setPrimaryKey(['id']);
        $table->addIndex(['emp_number'], 'idx_emp_break_emp_number');
        $table->addIndex(['date'], 'idx_emp_break_date');
        $table->addIndex(['status'], 'idx_emp_break_status');
        $table->addForeignKeyConstraint(
            'hs_hr_employee',
            ['emp_number'],
            ['emp_number'],
            ['onDelete' => 'CASCADE']
        );
        $table->addForeignKeyConstraint(
            'ohrm_attendance_record',
            ['attendance_id'],
            ['id'],
            ['onDelete' => 'SET NULL']
        );
        $table->addForeignKeyConstraint(
            'ohrm_break_configuration',
            ['break_config_id'],
            ['id'],
            ['onDelete' => 'RESTRICT']
        );
        $this->getSchemaManager()->createTable($table);
    }

    /**
     * Insert default break types
     */
    private function insertDefaultBreakTypes(): void
    {
        $qb = $this->createQueryBuilder();
        
        // Check if dinner break already exists
        $count = $qb->select('COUNT(*)')
            ->from('ohrm_break_configuration')
            ->where('break_type = :type')
            ->setParameter('type', 'dinner')
            ->executeQuery()
            ->fetchOne();
            
        if ($count == 0) {
            $this->createQueryBuilder()
                ->insert('ohrm_break_configuration')
                ->values([
                    'name' => ':name',
                    'break_type' => ':type',
                    'max_duration_minutes' => ':duration',
                    'is_active' => ':active'
                ])
                ->setParameter('name', 'Dinner Break')
                ->setParameter('type', 'dinner')
                ->setParameter('duration', 60)
                ->setParameter('active', 1)
                ->executeQuery();
        }

        // Check if prayer break already exists
        $qb2 = $this->createQueryBuilder();
        $count2 = $qb2->select('COUNT(*)')
            ->from('ohrm_break_configuration')
            ->where('break_type = :type')
            ->setParameter('type', 'prayer')
            ->executeQuery()
            ->fetchOne();
            
        if ($count2 == 0) {
            $this->createQueryBuilder()
                ->insert('ohrm_break_configuration')
                ->values([
                    'name' => ':name',
                    'break_type' => ':type',
                    'max_duration_minutes' => ':duration',
                    'is_active' => ':active'
                ])
                ->setParameter('name', 'Prayer Break')
                ->setParameter('type', 'prayer')
                ->setParameter('duration', 30)
                ->setParameter('active', 1)
                ->executeQuery();
        }
    }
}
