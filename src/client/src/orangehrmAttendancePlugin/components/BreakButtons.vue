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
  <div class="orangehrm-break-container">
    <oxd-text tag="h6" class="orangehrm-break-title"> Breaks </oxd-text>

    <div v-if="activeBreak" class="orangehrm-break-active">
      <oxd-text tag="p" class="orangehrm-break-name">
        {{ activeBreak.breakName }}
      </oxd-text>
      <oxd-text tag="h5" class="orangehrm-break-timer">
        {{ breakTimer }}
      </oxd-text>
      <oxd-button display-type="danger" label="End Break" @click="endBreak" />
    </div>

    <div v-else-if="canTakeBreak" class="orangehrm-break-buttons">
      <oxd-button
        v-for="config in breakConfigurations"
        :key="config.id"
        display-type="secondary"
        :label="config.name"
        class="orangehrm-break-button"
        @click="startBreak(config.id)"
      />
    </div>
  </div>
</template>

<script>
import {APIService} from '@ohrm/core/util/services/api.service';

export default {
  name: 'BreakButtons',

  setup() {
    const http = new APIService(
      window.appGlobal.baseUrl,
      '/api/v2/attendance/breaks',
    );
    return {
      http,
    };
  },

  data() {
    return {
      breakConfigurations: [],
      activeBreak: null,
      canTakeBreak: false,
      breakTimer: '00:00:00',
      timerInterval: null,
    };
  },

  beforeMount() {
    this.fetchBreakConfigurations();
    this.checkActiveBreak();
    this.checkCanTakeBreak();
  },

  beforeUnmount() {
    if (this.timerInterval) {
      clearInterval(this.timerInterval);
    }
  },

  methods: {
    async fetchBreakConfigurations() {
      try {
        const response = await this.http.request({
          method: 'GET',
          url: '/api/v2/attendance/breaks/configurations',
        });
        this.breakConfigurations = response.data.data || [];
      } catch (error) {
        // Failed to load break configurations
        this.breakConfigurations = [];
      }
    },

    async checkActiveBreak() {
      try {
        const response = await this.http.request({
          method: 'GET',
          url: '/api/v2/attendance/breaks/active',
        });

        if (response.data.data && response.data.data.id) {
          this.activeBreak = response.data.data;
          // Ensure breakStartTime is set, use current time if not available
          if (!this.activeBreak.breakStartTime) {
            this.activeBreak.breakStartTime = new Date().toISOString();
          }
          this.startTimer();
        }
      } catch (error) {
        // No active break or error
        this.activeBreak = null;
      }
    },

    async checkCanTakeBreak() {
      try {
        const response = await this.http.request({
          method: 'GET',
          url: '/api/v2/attendance/records/latest',
        });

        const {data} = response.data;
        // Can take break if punched in and not punched out
        this.canTakeBreak = data?.punchIn && !data?.punchOut;
      } catch (error) {
        // Failed to check can take break
        this.canTakeBreak = false;
      }
    },

    async startBreak(breakConfigId) {
      // First check and end any existing active break
      try {
        const checkResponse = await this.http.request({
          method: 'GET',
          url: '/api/v2/attendance/breaks/active',
        });

        if (checkResponse.data.data && checkResponse.data.data.id) {
          // End the existing break first
          await this.http.request({
            method: 'POST',
            url: '/api/v2/attendance/breaks/end',
          });

          if (this.timerInterval) {
            clearInterval(this.timerInterval);
          }
        }
      } catch (error) {
        // No active break or error, continue
      }

      // Now start new break
      try {
        const response = await this.http.request({
          method: 'POST',
          url: '/api/v2/attendance/breaks/start',
          data: {
            breakConfigId: breakConfigId,
          },
        });

        this.activeBreak = response.data.data;
        // Ensure breakStartTime is set for timer calculation
        if (!this.activeBreak.breakStartTime) {
          this.activeBreak.breakStartTime = new Date().toISOString();
        }
        this.canTakeBreak = false;
        this.startTimer();

        this.$toast.success({
          title: this.$t('general.success'),
          message: this.$t('attendance.break_started'),
        });
      } catch (error) {
        this.$toast.error({
          title: this.$t('general.error'),
          message:
            error.response?.data?.error?.message ||
            this.$t('attendance.failed_to_start_break'),
        });
      }
    },

    async endBreak() {
      try {
        await this.http.request({
          method: 'POST',
          url: '/api/v2/attendance/breaks/end',
        });

        if (this.timerInterval) {
          clearInterval(this.timerInterval);
        }

        this.activeBreak = null;
        this.breakTimer = '00:00:00';

        this.$toast.success({
          title: this.$t('general.success'),
          message: this.$t('attendance.break_ended'),
        });
      } catch (error) {
        this.$toast.error({
          title: this.$t('general.error'),
          message:
            error.response?.data?.error?.message ||
            this.$t('attendance.failed_to_end_break'),
        });
      }
    },

    startTimer() {
      if (this.timerInterval) {
        clearInterval(this.timerInterval);
      }

      this.updateTimer();
      this.timerInterval = setInterval(() => {
        this.updateTimer();
      }, 1000);
    },

    updateTimer() {
      if (!this.activeBreak || !this.activeBreak.breakStartTime) {
        this.breakTimer = '00:00:00';
        return;
      }

      try {
        const startTime = new Date(this.activeBreak.breakStartTime);
        const now = new Date();

        // Validate the date is valid
        if (isNaN(startTime.getTime())) {
          console.error(
            'Invalid breakStartTime:',
            this.activeBreak.breakStartTime,
          );
          this.breakTimer = '00:00:00';
          return;
        }

        const diffSeconds = Math.floor((now - startTime) / 1000);

        // Ensure positive value
        const absoluteDiff = Math.max(0, diffSeconds);

        const hours = Math.floor(absoluteDiff / 3600);
        const minutes = Math.floor((absoluteDiff % 3600) / 60);
        const seconds = absoluteDiff % 60;

        this.breakTimer = `${String(hours).padStart(2, '0')}:${String(
          minutes,
        ).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
      } catch (error) {
        console.error('Error updating timer:', error);
        this.breakTimer = '00:00:00';
      }
    },
  },
};
</script>

<style scoped lang="scss">
.orangehrm-break-container {
  padding: 1rem;
  margin-bottom: 1rem;
  border: 1px solid #d0d0d0;
  border-radius: 4px;
  background-color: #f9f9f9;
}

.orangehrm-break-title {
  margin-bottom: 1rem;
  font-weight: 600;
}

.orangehrm-break-disabled {
  padding: 0.5rem;
  color: #666;
}

.orangehrm-break-active {
  text-align: center;
  padding: 1rem;
}

.orangehrm-break-name {
  font-weight: 600;
  margin-bottom: 0.5rem;
  font-size: 1rem;
}

.orangehrm-break-timer {
  font-size: 2rem;
  font-weight: bold;
  margin: 1rem 0;
  color: #ff5722;
  font-family: monospace;
}

.orangehrm-break-buttons {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

.orangehrm-break-button {
  flex: 1;
  min-width: 200px;
}
</style>
