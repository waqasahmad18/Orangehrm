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
        {{ $t('attendance.employee_breaks_report') }}
      </oxd-text>

      <oxd-divider />

      <div class="orangehrm-paper-container">
        <!-- Filters -->
        <oxd-form @submit-valid="onSearch">
          <oxd-form-row>
            <oxd-grid :cols="3" class="orangehrm-full-width-grid">
              <oxd-grid-item>
                <employee-autocomplete
                  v-model="filters.employee"
                  :rules="rules.employee"
                />
              </oxd-grid-item>
              <oxd-grid-item>
                <date-input
                  v-model="filters.fromDate"
                  :label="$t('general.from_date')"
                  :rules="rules.fromDate"
                />
              </oxd-grid-item>
              <oxd-grid-item>
                <date-input
                  v-model="filters.toDate"
                  :label="$t('general.to_date')"
                  :rules="rules.toDate"
                />
              </oxd-grid-item>
            </oxd-grid>
          </oxd-form-row>

          <oxd-divider />

          <oxd-form-actions>
            <oxd-button
              type="button"
              display-type="ghost"
              :label="$t('general.reset')"
              @click="onReset"
            />
            <submit-button :label="$t('general.search')" />
          </oxd-form-actions>
        </oxd-form>
      </div>

      <br />

      <!-- Break Records Table -->
      <div class="orangehrm-paper-container">
        <div class="orangehrm-header-container">
          <oxd-text tag="h6" class="orangehrm-main-title">
            {{ $t('attendance.break_records') }}
          </oxd-text>
        </div>

        <table-header
          :selected="0"
          :total="total"
          :loading="isLoading"
        ></table-header>

        <div class="orangehrm-container">
          <oxd-card-table
            v-model:selected="checkedItems"
            :headers="headers"
            :items="items?.data"
            :selectable="false"
            :clickable="false"
            :loading="isLoading"
            row-decorator="oxd-table-decorator-card"
          />
        </div>

        <div class="orangehrm-bottom-container">
          <oxd-pagination
            v-if="showPaginator"
            v-model:current="currentPage"
            :length="pages"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {computed, ref} from 'vue';
import {APIService} from '@ohrm/core/util/services/api.service';
import usePaginate from '@ohrm/core/util/composable/usePaginate';
import useDateFormat from '@/core/util/composable/useDateFormat';
import {formatDate, parseDate} from '@/core/util/helper/datefns';
import useLocale from '@/core/util/composable/useLocale';
import EmployeeAutocomplete from '@/core/components/inputs/EmployeeAutocomplete';

export default {
  name: 'EmployeeBreaksReport',

  components: {
    'employee-autocomplete': EmployeeAutocomplete,
  },

  setup() {
    const {jsDateFormat} = useDateFormat();
    const {locale} = useLocale();
    const filters = ref({
      employee: null,
      fromDate: null,
      toDate: null,
    });

    const serializedFilters = computed(() => {
      return {
        empNumber: filters.value.employee?.id,
        fromDate: filters.value.fromDate,
        toDate: filters.value.toDate,
      };
    });

    const http = new APIService(
      window.appGlobal.baseUrl,
      '/api/v2/attendance/breaks/report',
    );

    const {
      showPaginator,
      currentPage,
      total,
      pages,
      pageSize,
      response,
      isLoading,
      execQuery,
    } = usePaginate(http, {
      query: serializedFilters,
    });

    return {
      http,
      showPaginator,
      currentPage,
      isLoading,
      total,
      pages,
      pageSize,
      execQuery,
      items: response,
      filters,
      jsDateFormat,
      locale,
    };
  },

  data() {
    return {
      headers: [
        {
          name: 'empNumber',
          title: this.$t('general.employee_id'),
          style: {flex: 1},
        },
        {
          name: 'date',
          slot: 'title',
          title: this.$t('general.date'),
          style: {flex: 1},
        },
        {
          name: 'breakName',
          title: this.$t('attendance.break_name'),
          style: {flex: 1},
        },
        {
          name: 'breakStartTime',
          title: this.$t('attendance.start_time'),
          style: {flex: 1},
        },
        {
          name: 'breakEndTime',
          title: this.$t('attendance.end_time'),
          style: {flex: 1},
        },
        {
          name: 'duration',
          title: this.$t('attendance.duration'),
          style: {flex: 1},
        },
        {
          name: 'exceeded',
          title: this.$t('attendance.exceeded'),
          style: {flex: 1},
        },
        {
          name: 'status',
          title: this.$t('general.status'),
          style: {flex: 1},
        },
      ],
      checkedItems: [],
      rules: {
        employee: [],
        fromDate: [],
        toDate: [],
      },
    };
  },

  methods: {
    onSearch() {
      this.execQuery();
    },
    onReset() {
      this.filters.employee = null;
      this.filters.fromDate = null;
      this.filters.toDate = null;
      this.execQuery();
    },
    formatDateTime(datetime) {
      if (!datetime) return '';
      return formatDate(parseDate(datetime), 'yyyy-MM-dd HH:mm:ss');
    },
    formatDuration(seconds) {
      if (!seconds) return '00:00:00';
      const hours = Math.floor(seconds / 3600);
      const minutes = Math.floor((seconds % 3600) / 60);
      const secs = seconds % 60;
      return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(
        2,
        '0',
      )}:${String(secs).padStart(2, '0')}`;
    },
  },
};
</script>

<style scoped lang="scss">
.orangehrm-header-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}
</style>
