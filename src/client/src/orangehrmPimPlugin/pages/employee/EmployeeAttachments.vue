<!--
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
 -->

<template>
  <edit-employee-layout :employee-id="empNumber" screen="personal">
    <div class="orangehrm-horizontal-padding orangehrm-vertical-padding">
      <oxd-text tag="h6" class="orangehrm-main-title">
        {{ $t('general.attachments') }}
      </oxd-text>
      <profile-attachments
        :employee-id="empNumber"
        :allowed-file-types="allowedFileTypes"
        :max-file-size="maxFileSize"
        :screen="selectedScreen.id || selectedScreen"
      ></profile-attachments>
    </div>
  </edit-employee-layout>
</template>

<script>
import EditEmployeeLayout from '@/orangehrmPimPlugin/components/EditEmployeeLayout';
import ProfileAttachments from '@/orangehrmPimPlugin/components/ProfileAttachments';

export default {
  name: 'EmployeeAttachments',
  components: {
    'edit-employee-layout': EditEmployeeLayout,
    'profile-attachments': ProfileAttachments,
  },
  props: {
    empNumber: {
      type: String,
      required: true,
    },
    allowedFileTypes: {
      type: Array,
      required: true,
    },
    maxFileSize: {
      type: Number,
      required: true,
    },
  },
  data() {
    return {
      selectedScreen: {id: 'personal', label: 'Personal Details'},
      screenOptions: [
        {id: 'personal', label: 'Personal Details'},
        {id: 'contact', label: 'Contact Details'},
        {id: 'emergency', label: 'Emergency Contacts'},
        {id: 'dependents', label: 'Dependents'},
        {id: 'immigration', label: 'Immigration'},
        {id: 'qualifications', label: 'Qualifications'},
        {id: 'tax', label: 'Tax Exemptions'},
        {id: 'salary', label: 'Salary'},
        {id: 'job', label: 'Job'},
        {id: 'report-to', label: 'Report-to'},
        {id: 'membership', label: 'Memberships'},
      ],
    };
  },
};
</script>

<style scoped>
.oxd-divider {
  margin-top: 0;
  margin-bottom: 0;
}
</style>
