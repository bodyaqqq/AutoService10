<template>
  <div class="container py-5">
    <div class="page-header">
      <h1 class="page-title">Наши мастера</h1>
      <p class="page-subtitle">Опытные специалисты с многолетним стажем</p>
    </div>
    
    <div v-if="loading" class="loading-spinner">
      <div class="spinner"></div>
    </div>
    
    <div class="masters-grid">
      <div v-for="master in masters" :key="master.id" class="master-card">
        <div class="master-avatar">
          <span class="avatar-icon">👨‍🔧</span>
        </div>
        <h3 class="master-name">{{ master.name }}</h3>
        <p class="master-specialization">{{ master.specialization }}</p>
        <div class="master-info">
          <div class="master-contact">
            <span class="contact-label">Телефон</span>
            <span class="contact-value">{{ master.phone }}</span>
          </div>
          <div class="master-stats">
            <span class="stats-label">Выполнено работ</span>
            <span class="stats-value">{{ master.appointments_count || 0 }}</span>
          </div>
        </div>
        <router-link :to="`/create?master_id=${master.id}`" class="btn-book">
          Записаться
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const masters = ref([])
const loading = ref(false)

const loadMasters = async () => {
  loading.value = true
  try {
    const response = await api.getMasters()
    if (response.data.success) {
      masters.value = response.data.data
    }
  } catch (error) {
    console.error('Ошибка загрузки мастеров:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadMasters()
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

.masters-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 32px;
}

.master-card {
  background: white;
  border-radius: 20px;
  padding: 32px;
  text-align: center;
  transition: all 0.3s ease;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.master-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.master-avatar {
  width: 100px;
  height: 100px;
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
}

.avatar-icon {
  font-size: 48px;
}

.master-name {
  font-size: 1.5rem;
  font-weight: 600;
  color: #1e293b;
  margin-bottom: 8px;
}

.master-specialization {
  color: #2563eb;
  font-weight: 500;
  margin-bottom: 24px;
}

.master-info {
  background: #f8fafc;
  border-radius: 12px;
  padding: 16px;
  margin-bottom: 24px;
}

.master-contact, .master-stats {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
}

.master-contact:last-child, .master-stats:last-child {
  margin-bottom: 0;
}

.contact-label, .stats-label {
  font-size: 0.875rem;
  color: #64748b;
}

.contact-value, .stats-value {
  font-size: 0.875rem;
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
</style>