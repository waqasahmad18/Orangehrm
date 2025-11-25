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
  <div class="orangehrm-background-container">
    <div class="orangehrm-card-container">
      <oxd-text tag="h6" class="orangehrm-main-title">
        {{
          isPunchedIn ? $t('attendance.punch_out') : $t('attendance.punch_in')
        }}
      </oxd-text>

      <oxd-divider />

      <!-- Status display after punch in -->
      <div v-if="isPunchedIn" class="orangehrm-attendance-status">
        <oxd-text tag="p" class="orangehrm-punch-label"
          >{{ $t('attendance.punched_in_time') }}:</oxd-text
        >
        <oxd-text tag="p" class="orangehrm-punch-time">
          {{ previousAttendanceRecordDate }} {{ previousAttendanceRecordTime }}
          <oxd-text tag="span" class="orangehrm-punch-timezone"
            >(GMT {{ previousRecordTimezone }})</oxd-text
          >
        </oxd-text>
      </div>

      <!-- wrapper -->
      <div class="orangehrm-paper-container">
        <record-attendance
          v-bind="$attrs"
          :attendance-record-id="isPunchedIn ? attendanceRecord?.id : null"
          :hide-date-time="true"
          :is-editable="!isPunchedIn"
          :skip-reload="true"
          @attendance-updated="onAttendanceUpdated"
          :button-label="
            isPunchedIn ? $t('attendance.out') : $t('attendance.in')
          "
        ></record-attendance>
      </div>
    </div>
  </div>
</template>

<script>
import {APIService} from '@ohrm/core/util/services/api.service';
import {
  parseTime,
  parseDate,
  formatTime,
  formatDate,
  getStandardTimezone,
} from '@/core/util/helper/datefns';
import useDateFormat from '@/core/util/composable/useDateFormat';
import useLocale from '@/core/util/composable/useLocale';
import RecordAttendance from '@/orangehrmAttendancePlugin/components/RecordAttendance.vue';

export default {
  name: 'EmployeeAttendanceWidget',
  components: {
    'record-attendance': RecordAttendance,
  },
  inheritAttrs: false,
  setup() {
    const http = new APIService(
      window.appGlobal.baseUrl,
      '/api/v2/attendance/records',
    );
    const {jsDateFormat, timeFormat, jsTimeFormat} = useDateFormat();
    const {locale} = useLocale();
    return {
      http,
      locale,
      timeFormat,
      jsTimeFormat,
      jsDateFormat,
    };
  },
  data() {
    return {
      attendanceRecord: {
        id: null,
        punchIn: null,
        punchOut: null,
      },
      previousRecordTimezone: null,
      isLoading: false,
      refreshInterval: null,
    };
  },
  computed: {
    isPunchedIn() {
      // Consider punchOut 'present' only if it has a meaningful time
      const {punchIn, punchOut} = this.attendanceRecord || {};
      const punchOutHasTime = !!(
        punchOut &&
        (punchOut.userTime || punchOut.utcTime)
      );
      return !!punchIn && !punchOutHasTime;
    },
    previousAttendanceRecordDate() {
      if (!this.attendanceRecord?.punchIn) return null;
      return formatDate(
        parseDate(this.attendanceRecord.punchIn.userDate),
        this.jsDateFormat,
        {locale: this.locale},
      );
    },
    previousAttendanceRecordTime() {
      if (!this.attendanceRecord?.punchIn) return null;
      return formatTime(
        parseTime(this.attendanceRecord.punchIn.userTime, this.timeFormat),
        this.jsTimeFormat,
      );
    },
  },
  mounted() {
    this.fetchLatestAttendance();
    // Periodically refresh current open punch-in (e.g., every minute) so UI stays updated
    this.refreshInterval = setInterval(this.fetchLatestAttendance, 60000);
  },
  beforeUnmount() {
    if (this.refreshInterval) clearInterval(this.refreshInterval);
  },
  methods: {
    fetchLatestAttendance() {
      this.isLoading = true;
      this.http
        .request({method: 'GET', url: '/api/v2/attendance/records/latest'})
        .then((response) => {
          if (response?.data?.data) {
            // API returns { id, punchIn, punchOut } at top-level
            this.attendanceRecord.id = response.data.data.id ?? null;
            this.attendanceRecord.punchIn = response.data.data.punchIn ?? null;
            const po = response.data.data.punchOut || null;
            // If punchOut object exists but has no times, treat as null
            if (
              po &&
              !po.userTime &&
              !po.utcTime &&
              !po.userDate &&
              !po.utcDate
            ) {
              this.attendanceRecord.punchOut = null;
            } else {
              this.attendanceRecord.punchOut = po;
            }
            this.previousRecordTimezone = getStandardTimezone(
              this.attendanceRecord.punchIn?.offset,
            );
          }
        })
        .catch((error) => {
          // If no record found (404), reset state
          if (error?.response?.status === 404) {
            this.attendanceRecord.id = null;
            this.attendanceRecord.punchIn = null;
            this.attendanceRecord.punchOut = null;
            this.previousRecordTimezone = null;
          }
        })
        .finally(() => {
          this.isLoading = false;
        });
    },
    onAttendanceUpdated() {
      // Force immediate UI refresh after attendance action
      // Add small delay to ensure backend has completed transaction
      setTimeout(() => {
        this.fetchLatestAttendance();
      }, 500);
    },
  },
};
</script>

<style lang="scss" scoped></style>
