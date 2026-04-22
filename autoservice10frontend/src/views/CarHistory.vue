<template>
  <div class="container py-5">
    <div class="page-header">
      <h1 class="page-title">История ремонтов</h1>
      <p class="page-subtitle">Поиск истории обслуживания автомобиля</p>
    </div>
    
    <div class="search-section">
      <div class="search-card">
        <div class="search-wrapper">
          <input 
            type="text" 
            class="search-input" 
            v-model="carNumber" 
            placeholder="Введите номер автомобиля"
            @keyup.enter="search"
          >
          <button class="search-button" @click="search">
            Найти
          </button>
        </div>
      </div>
    </div>
    
    <div v-if="history.length > 0" class="history-list">
      <div v-for="item in history" :key="item.id" class="history-card">
        <div class="history-header">
          <div class="history-date">
            <span class="date-label">Дата ремонта</span>
            <span class="date-value">{{ formatDate(item.appointment_time) }}</span>
          </div>
          <div class="history-status">
            <span class="status-badge status-completed">Выполнено</span>
          </div>
        </div>
        <div class="history-body">
          <div class="history-info">
            <div class="info-row">
              <div class="info-cell">
                <span class="info-icon">🔧</span>
                <div class="info-content">
                  <span class="info-label">Услуга</span>
                  <span class="info-value">{{ item.service?.name }}</span>
                </div>
              </div>
              <div class="info-cell">
                <span class="info-icon">👨‍🔧</span>
                <div class="info-content">
                  <span class="info-label">Мастер</span>
                  <span class="info-value">{{ item.master?.name }}</span>
                </div>
              </div>
              <div class="info-cell">
                <span class="info-icon">💰</span>
                <div class="info-content">
                  <span class="info-label">Стоимость</span>
                  <span class="info-value">{{ formatPrice(item.service?.price) }} ₽</span>
                </div>
              </div>
            </div>
          </div>
          <div v-if="item.notes" class="history-notes">
            <span class="notes-label">Примечания:</span>
            <span class="notes-value">{{ item.notes }}</span>
          </div>
        </div>
      </div>
    </div>
    
    <div v-else-if="searched && !loading" class="empty-state">
      <div class="empty-icon">📋</div>
      <p class="empty-text">История ремонтов не найдена</p>
      <p class="empty-hint">Проверьте правильность номера автомобиля</p>
    </div>
    
    <div v-if="loading" class="loading-spinner">
      <div class="spinner"></div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import api from '../services/api'

const carNumber = ref('')
const history = ref([])
const searched = ref(false)
const loading = ref(false)

const search = async () => {
  if (!carNumber.value.trim()) {
    alert('Введите номер автомобиля')
    return
  }
  
  loading.value = true
  try {
    const response = await api.getCarHistory(carNumber.value)
    if (response.data.success) {
      history.value = response.data.data
      searched.value = true
    }
  } catch (error) {
    console.error('Ошибка загрузки истории:', error)
    alert('Ошибка загрузки истории')
  } finally {
    loading.value = false
  }
}

const formatDate = (date) => {
  return date ? new Date(date).toLocaleString('ru-RU') : ''
}

const formatPrice = (price) => {
  return price ? Number(price).toLocaleString('ru-RU') : '0'
}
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

.search-section {
  max-width: 600px;
  margin: 0 auto 48px;
}

.search-card {
  background: white;
  border-radius: 20px;
  padding: 8px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.search-wrapper {
  display: flex;
  gap: 12px;
}

.search-input {
  flex: 1;
  padding: 14px 20px;
  border: none;
  border-radius: 12px;
  font-size: 1rem;
  background: #f8fafc;
}

.search-input:focus {
  outline: none;
  background: white;
  box-shadow: 0 0 0 2px #2563eb;
}

.search-button {
  padding: 14px 32px;
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  color: white;
  border: none;
  border-radius: 12px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
}

.search-button:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
}

.history-list {
  max-width: 800px;
  margin: 0 auto;
}

.history-card {
  background: white;
  border-radius: 20px;
  margin-bottom: 20px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}

.history-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.history-header {
  background: #f8fafc;
  padding: 20px 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #e2e8f0;
}

.history-date {
  display: flex;
  flex-direction: column;
}

.date-label {
  font-size: 0.75rem;
  color: #64748b;
  margin-bottom: 4px;
}

.date-value {
  font-size: 0.875rem;
  font-weight: 500;
  color: #1e293b;
}

.status-badge {
  display: inline-block;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 500;
}

.status-completed {
  background: #d1fae5;
  color: #059669;
}

.history-body {
  padding: 24px;
}

.history-info {
  margin-bottom: 20px;
}

.info-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
}

.info-cell {
  display: flex;
  align-items: center;
  gap: 12px;
}

.info-icon {
  font-size: 24px;
}

.info-content {
  display: flex;
  flex-direction: column;
}

.info-label {
  font-size: 0.75rem;
  color: #64748b;
  margin-bottom: 4px;
}

.info-value {
  font-size: 0.875rem;
  font-weight: 500;
  color: #1e293b;
}

.history-notes {
  padding-top: 16px;
  border-top: 1px solid #e2e8f0;
}

.notes-label {
  font-size: 0.75rem;
  color: #64748b;
  margin-right: 8px;
}

.notes-value {
  font-size: 0.875rem;
  color: #475569;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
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
</style>