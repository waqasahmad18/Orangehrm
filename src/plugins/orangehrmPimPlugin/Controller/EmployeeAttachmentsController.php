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

namespace OrangeHRM\Pim\Controller;

use OrangeHRM\Core\Vue\Component;
use OrangeHRM\Core\Vue\Prop;
use OrangeHRM\Framework\Http\Request;

class EmployeeAttachmentsController extends BaseViewEmployeeController
{
    /**
     * @inheritDoc
     */
    public function preRender(Request $request): void
    {
        $empNumber = $request->attributes->get('empNumber');
        if ($empNumber) {
            $component = new Component('employee-attachments');
            $component->addProp(new Prop('emp-number', Prop::TYPE_NUMBER, $empNumber));
            $this->setComponent($component);

            // Provide permissions for all attachment screens so UI can enable actions per screen
            $this->setPermissionsForEmployee([
                'personal_attachment',
                'contact_attachment',
                'emergency_attachment',
                'dependents_attachment',
                'immigration_attachment',
                'qualifications_attachment',
                'tax_attachment',
                'salary_attachment',
                'job_attachment',
                'report-to_attachment',
                'membership_attachment',
            ], (int)$empNumber);
        } else {
            $this->handleBadRequest();
        }
    }

    /**
     * @inheritDoc
     */
    protected function getDataGroupsForCapabilityCheck(): array
    {
        // Allow access if user can read at least one PIM data group commonly available
        // Using personal_information keeps parity with other PIM sections
        return ['personal_information'];
    }
}
