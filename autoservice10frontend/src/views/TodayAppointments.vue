<template>
  <div class="container py-5">
    <div class="page-header">
      <h1 class="page-title">Записи на сегодня</h1>
      <p class="page-subtitle">Текущие записи на {{ todayDate }}</p>
    </div>
    
    <div v-if="loading" class="loading-spinner">
      <div class="spinner"></div>
    </div>
    
    <div class="today-stats" v-if="statistics.total > 0">
      <div class="stat-card">
        <div class="stat-value">{{ statistics.total }}</div>
        <div class="stat-label">Всего записей</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ statistics.pending }}</div>
        <div class="stat-label">В ожидании</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ statistics.confirmed }}</div>
        <div class="stat-label">Подтверждено</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ statistics.completed }}</div>
        <div class="stat-label">Выполнено</div>
      </div>
    </div>
    
    <div class="appointments-list">
      <div v-for="appointment in appointments" :key="appointment.id" class="appointment-card">
        <div class="appointment-time">
          <div class="time-value">{{ formatTime(appointment.appointment_time) }}</div>
        </div>
        
        <div class="appointment-content">
          <div class="appointment-header">
            <div class="client-info">
              <h4 class="client-name">{{ appointment.client_name }}</h4>
              <span class="client-phone">{{ appointment.client_phone }}</span>
            </div>
            <span :class="'status-badge status-' + appointment.status">
              {{ getStatusText(appointment.status) }}
            </span>
          </div>
          
          <div class="appointment-details">
            <div class="detail-row">
              <div class="detail-col">
                <div class="detail-info">
                  <span class="detail-label">Автомобиль</span>
                  <span class="detail-value">{{ appointment.client_car }}</span>
                </div>
              </div>
              
              <div class="detail-row">
                <div class="detail-info">
                  <span class="detail-label">Услуга</span>
                  <span class="detail-value">{{ appointment.service?.name || '—' }}</span>
                </div>
              </div>
              
              <div class="detail-col">
                <div class="detail-info">
                  <span class="detail-label">Мастер</span>
                  <span class="detail-value">{{ appointment.master?.name || '—' }}</span>
                </div>
              </div>
            </div>
          </div>
          
          <div v-if="appointment.notes" class="appointment-notes">
            <span class="notes-text">{{ appointment.notes }}</span>
          </div>
        </div>
      </div>
      
      <div v-if="appointments.length === 0 && !loading" class="empty-state">
        <p class="empty-text">Нет записей на сегодня</p>
        <p class="empty-hint">Записи появятся здесь после бронирования</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '../services/api'

const appointments = ref([])
const statistics = ref({})
const loading = ref(false)

const todayDate = computed(() => {
  return new Date().toLocaleDateString('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  })
})

const loadToday = async () => {
  loading.value = true
  try {
    const response = await api.getTodayAppointments()
    if (response.data.success) {
      appointments.value = response.data.data.appointments
      statistics.value = response.data.data.statistics
    }
  } catch (error) {
    console.error('Ошибка загрузки записей:', error)
  } finally {
    loading.value = false
  }
}

const formatTime = (date) => {
  return date ? new Date(date).toLocaleTimeString('ru-RU', { 
    hour: '2-digit', 
    minute: '2-digit' 
  }) : ''
}

const getStatusText = (status) => {
  const texts = {
    pending: 'В ожидании',
    confirmed: 'Подтверждено',
    completed: 'Выполнено',
    cancelled: 'Отменено'
  }
  return texts[status] || status
}

onMounted(() => {
  loadToday()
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

.today-stats {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  margin-bottom: 48px;
}

.stat-card {
  background: white;
  padding: 24px;
  border-radius: 20px;
  text-align: center;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.stat-value {
  font-size: 2.5rem;
  font-weight: 700;
  color: #2563eb;
  margin-bottom: 8px;
}

.stat-label {
  font-size: 0.875rem;
  color: #64748b;
}

.appointments-list {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.appointment-card {
  background: white;
  border-radius: 20px;
  display: flex;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}

.appointment-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.appointment-time {
  width: 120px;
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 8px;
  color: white;
}

.time-icon {
  font-size: 24px;
}

.time-value {
  font-size: 1.25rem;
  font-weight: 700;
}

.appointment-content {
  flex: 1;
  padding: 24px;
}

.appointment-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 20px;
  padding-bottom: 16px;
  border-bottom: 1px solid #e2e8f0;
}

.client-info {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.client-name {
  font-size: 1.125rem;
  font-weight: 600;
  color: #1e293b;
  margin: 0;
}

.client-phone {
  font-size: 0.875rem;
  color: #64748b;
}

.status-badge {
  display: inline-block;
  padding: 6px 14px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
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

.appointment-details {
  margin-bottom: 16px;
}

.detail-row {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}

.detail-col {
  display: flex;
  align-items: center;
  gap: 12px;
}

.detail-icon {
  width: 40px;
  height: 40px;
  background: #f8fafc;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
}

.detail-info {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.detail-label {
  font-size: 0.7rem;
  color: #94a3b8;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.detail-value {
  font-size: 0.875rem;
  font-weight: 500;
  color: #1e293b;
}

.appointment-notes {
  background: #f8fafc;
  padding: 12px 16px;
  border-radius: 12px;
  display: flex;
  align-items: flex-start;
  gap: 12px;
}

.notes-icon {
  font-size: 16px;
}

.notes-text {
  font-size: 0.875rem;
  color: #64748b;
  line-height: 1.5;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  background: white;
  border-radius: 20px;
}

.empty-icon {
  font-size: 64px;
  margin-bottom: 20px;
  opacity: 0.5;
}

.empty-text {
  font-size: 1.125rem;
  color: #64748b;
  margin-bottom: 8px;
}

.empty-hint {
  font-size: 0.875rem;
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

@media (max-width: 768px) {
  .today-stats {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
  }
  
  .stat-card {
    padding: 16px;
  }
  
  .stat-value {
    font-size: 1.75rem;
  }
  
  .appointment-card {
    flex-direction: column;
  }
  
  .appointment-time {
    width: 100%;
    padding: 16px;
    flex-direction: row;
    justify-content: center;
    gap: 12px;
  }
  
  .time-icon {
    font-size: 20px;
  }
  
  .time-value {
    font-size: 1rem;
  }
  
  .appointment-content {
    padding: 20px;
  }
  
  .appointment-header {
    flex-direction: column;
    gap: 12px;
  }
  
  .detail-row {
    grid-template-columns: 1fr;
    gap: 16px;
  }
  
  .detail-col {
    gap: 8px;
  }
  
  .detail-icon {
    width: 32px;
    height: 32px;
    font-size: 16px;
  }
}
</style>