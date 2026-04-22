<template>
  <div class="container py-5">
    <div class="page-header">
      <h1 class="page-title">Все записи</h1>
      <p class="page-subtitle">Управление записями клиентов</p>
    </div>
    
    <div v-if="loading" class="loading-spinner">
      <div class="spinner"></div>
    </div>
    
    <div class="table-wrapper">
      <table class="appointments-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Клиент</th>
            <th>Автомобиль</th>
            <th>Услуга</th>
            <th>Мастер</th>
            <th>Дата и время</th>
            <th>Статус</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="appointment in appointments" :key="appointment.id">
            <td>{{ appointment.id }}</td>
            <td>
              <strong>{{ appointment.client_name }}</strong>
              <small>{{ appointment.client_phone }}</small>
            </td>
            <td>{{ appointment.client_car }}</td>
            <td>{{ appointment.service?.name }}</td>
            <td>{{ appointment.master?.name }}</td>
            <td>{{ formatDate(appointment.appointment_time) }}</td>
            <td>
              <span :class="'status-badge status-' + appointment.status">
                {{ getStatusText(appointment.status) }}
              </span>
            </td>
          </tr>
          <tr v-if="appointments.length === 0">
            <td colspan="7" class="empty-cell">Нет записей</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const appointments = ref([])
const loading = ref(false)

const loadAppointments = async () => {
  loading.value = true
  try {
    const response = await api.getAppointments()
    if (response.data.success) {
      appointments.value = response.data.data.data
    }
  } catch (error) {
    console.error('Ошибка загрузки записей:', error)
  } finally {
    loading.value = false
  }
}

const formatDate = (date) => {
  return date ? new Date(date).toLocaleString('ru-RU') : ''
}

const getStatusText = (status) => {
  const texts = {
    pending: 'Ожидание',
    confirmed: 'Подтверждено',
    completed: 'Выполнено',
    cancelled: 'Отменено'
  }
  return texts[status] || status
}

onMounted(() => {
  loadAppointments()
})
</script>

<style scoped>
.page-header {
  text-align: center;
  margin-bottom: 48px;
}

.page-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 12px;
}

.page-subtitle {
  font-size: 1.125rem;
  color: #64748b;
}

.table-wrapper {
  background: white;
  border-radius: 20px;
  overflow-x: auto;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.appointments-table {
  width: 100%;
  border-collapse: collapse;
}

.appointments-table thead th {
  background: #f8fafc;
  padding: 16px 20px;
  text-align: left;
  font-weight: 600;
  color: #1e293b;
  border-bottom: 1px solid #e2e8f0;
}

.appointments-table tbody td {
  padding: 16px 20px;
  border-bottom: 1px solid #f1f5f9;
}

.appointments-table tbody td small {
  display: block;
  font-size: 0.75rem;
  color: #64748b;
  margin-top: 4px;
}

.status-badge {
  display: inline-block;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 500;
}

.status-pending {
  background: #fef3c7;
  color: #d97706;
}

.status-confirmed {
  background: #dbeafe;
  color: #2563eb;
}

.status-completed {
  background: #d1fae5;
  color: #059669;
}

.status-cancelled {
  background: #fee2e2;
  color: #dc2626;
}

.empty-cell {
  text-align: center;
  padding: 60px !important;
  color: #94a3b8;
}

.loading-spinner {
  display: flex;
  justify-content: center;
  padding: 60px;
}

.spinner {
  width: 48px;
  height: 48px;
  border: 3px solid #e2e8f0;
  border-top-color: #2563eb;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}
</style>