<template>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="form-container">
          <div class="form-header">
            <h2 class="form-title">Новая запись</h2>
            <p class="form-subtitle">Заполните форму для записи на обслуживание</p>
          </div>
          
          <form @submit.prevent="submit" class="appointment-form">
            <div class="form-group">
              <label class="form-label">Услуга</label>
              <select class="form-select" v-model="form.service_id" required>
                <option value="">Выберите услугу</option>
                <option v-for="service in services" :key="service.id" :value="service.id">
                  {{ service.name }} - {{ formatPrice(service.price) }} ₽ ({{ service.duration_minutes }} мин)
                </option>
              </select>
            </div>
            
            <div class="form-group">
              <label class="form-label">Мастер</label>
              <select class="form-select" v-model="form.master_id" required>
                <option value="">Выберите мастера</option>
                <option v-for="master in masters" :key="master.id" :value="master.id">
                  {{ master.name }} ({{ master.specialization }})
                </option>
              </select>
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Ваше имя</label>
                  <input type="text" class="form-control" v-model="form.client_name" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Телефон</label>
                  <input type="tel" class="form-control" v-model="form.client_phone" required>
                </div>
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">Автомобиль</label>
              <input type="text" class="form-control" v-model="form.client_car" 
                     placeholder="Марка, модель, номер" required>
            </div>
            
            <div class="form-group">
              <label class="form-label">Дата и время</label>
              <input type="datetime-local" class="form-control" v-model="form.appointment_time" required>
            </div>
            
            <div class="form-group">
              <label class="form-label">Примечания</label>
              <textarea class="form-control" v-model="form.notes" rows="3" 
                        placeholder="Дополнительная информация"></textarea>
            </div>
            
            <button type="submit" class="btn-submit" :disabled="loading">
              {{ loading ? 'Отправка...' : 'Записаться' }}
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import api from '../services/api'

const router = useRouter()
const route = useRoute()

const services = ref([])
const masters = ref([])
const loading = ref(false)

const form = ref({
  service_id: '',
  master_id: '',
  client_name: '',
  client_phone: '',
  client_car: '',
  appointment_time: '',
  notes: ''
})

const loadServices = async () => {
  try {
    const response = await api.getServices()
    if (response.data.success) {
      services.value = response.data.data
    }
  } catch (error) {
    console.error('Ошибка загрузки услуг:', error)
  }
}

const loadMasters = async () => {
  try {
    const response = await api.getMasters()
    if (response.data.success) {
      masters.value = response.data.data
    }
  } catch (error) {
    console.error('Ошибка загрузки мастеров:', error)
  }
}

const submit = async () => {
  loading.value = true
  try {
    const response = await api.createAppointment(form.value)
    if (response.data.success) {
      alert('Запись успешно создана')
      router.push('/appointments')
    } else {
      alert(response.data.message)
    }
  } catch (error) {
    alert('Ошибка: ' + (error.response?.data?.message || 'Не удалось создать запись'))
  } finally {
    loading.value = false
  }
}

const formatPrice = (price) => {
  return Number(price).toLocaleString('ru-RU')
}

onMounted(() => {
  loadServices()
  loadMasters()
  
  if (route.query.service_id) {
    form.value.service_id = parseInt(route.query.service_id)
  }
  if (route.query.master_id) {
    form.value.master_id = parseInt(route.query.master_id)
  }
})
</script>

<style scoped>
.form-container {
  background: white;
  border-radius: 24px;
  padding: 40px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.form-header {
  text-align: center;
  margin-bottom: 32px;
}

.form-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 8px;
}

.form-subtitle {
  color: #64748b;
}

.form-group {
  margin-bottom: 24px;
}

.form-label {
  display: block;
  font-weight: 500;
  color: #1e293b;
  margin-bottom: 8px;
}

.form-control, .form-select {
  width: 100%;
  padding: 12px 16px;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  font-size: 1rem;
  transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

textarea.form-control {
  resize: vertical;
}

.btn-submit {
  width: 100%;
  padding: 14px;
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  color: white;
  border: none;
  border-radius: 12px;
  font-size: 1rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-submit:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
}

.btn-submit:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>