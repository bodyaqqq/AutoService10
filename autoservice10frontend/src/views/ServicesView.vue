<template>
  <div class="container py-5">
    <div class="page-header">
      <h1 class="page-title">Наши услуги</h1>
      <p class="page-subtitle">Профессиональный ремонт и обслуживание автомобилей</p>
    </div>
    
    <div class="search-section">
      <div class="search-wrapper">
        <input 
          type="text" 
          class="search-input" 
          v-model="searchQuery" 
          @input="searchServices" 
          placeholder="Поиск услуг..."
        >
        <button class="search-button" @click="searchServices">
          Найти
        </button>
      </div>
    </div>
    
    <div v-if="loading" class="loading-spinner">
      <div class="spinner"></div>
    </div>
    
    <div class="services-grid">
      <div v-for="service in filteredServices" :key="service.id" class="service-card">
        <div class="service-card-inner">
          <div class="service-icon">
            <span class="icon">🔧</span>
          </div>
          <h3 class="service-title">{{ service.name }}</h3>
          <p class="service-description">{{ service.description || 'Описание отсутствует' }}</p>
          <div class="service-info">
            <div class="info-item">
              <span class="info-label">Цена</span>
              <span class="info-value">{{ formatPrice(service.price) }} ₽</span>
            </div>
            <div class="info-item">
              <span class="info-label">Длительность</span>
              <span class="info-value">{{ service.duration_minutes }} мин</span>
            </div>
          </div>
          <router-link :to="`/create?service_id=${service.id}`" class="btn-book">
            Записаться
          </router-link>
        </div>
      </div>
    </div>
    
    <div v-if="filteredServices.length === 0 && !loading" class="empty-state">
      <p>Услуги не найдены</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const services = ref([])
const filteredServices = ref([])
const searchQuery = ref('')
const loading = ref(false)

const loadServices = async () => {
  loading.value = true
  try {
    const response = await api.getServices()
    if (response.data.success) {
      services.value = response.data.data
      filteredServices.value = services.value
    }
  } catch (error) {
    console.error('Ошибка загрузки услуг:', error)
  } finally {
    loading.value = false
  }
}

const searchServices = () => {
  if (searchQuery.value) {
    filteredServices.value = services.value.filter(service =>
      service.name.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  } else {
    filteredServices.value = services.value
  }
}

const formatPrice = (price) => {
  return Number(price).toLocaleString('ru-RU')
}

onMounted(() => {
  loadServices()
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

.search-section {
  max-width: 500px;
  margin: 0 auto 48px;
}

.search-wrapper {
  display: flex;
  gap: 12px;
}

.search-input {
  flex: 1;
  padding: 12px 20px;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  font-size: 1rem;
  transition: all 0.3s ease;
}

.search-input:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.search-button {
  padding: 12px 28px;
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

.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
  gap: 32px;
}

.service-card {
  background: white;
  border-radius: 20px;
  padding: 4px;
  transition: all 0.3s ease;
}

.service-card:hover {
  transform: translateY(-8px);
}

.service-card-inner {
  background: white;
  border-radius: 16px;
  padding: 28px;
  text-align: center;
}

.service-icon {
  width: 64px;
  height: 64px;
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
}

.icon {
  font-size: 32px;
}

.service-title {
  font-size: 1.25rem;
  font-weight: 600;
  color: #1e293b;
  margin-bottom: 12px;
}

.service-description {
  color: #64748b;
  font-size: 0.875rem;
  line-height: 1.6;
  margin-bottom: 20px;
}

.service-info {
  display: flex;
  justify-content: space-between;
  margin-bottom: 24px;
  padding-top: 16px;
  border-top: 1px solid #e2e8f0;
}

.info-item {
  text-align: center;
}

.info-label {
  display: block;
  font-size: 0.75rem;
  color: #94a3b8;
  margin-bottom: 4px;
}

.info-value {
  display: block;
  font-size: 1rem;
  font-weight: 600;
  color: #1e293b;
}

.btn-book {
  display: inline-block;
  width: 100%;
  padding: 12px;
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  color: white;
  text-decoration: none;
  border-radius: 12px;
  font-weight: 500;
  text-align: center;
  transition: all 0.3s ease;
}

.btn-book:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
  color: white;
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

.empty-state {
  text-align: center;
  padding: 60px;
  color: #94a3b8;
}
</style>