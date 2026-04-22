import axios from 'axios';

const API_URL = 'http://mfnvcbk-m1.wsr.ru/laravel10/public';

const api = axios.create({
    baseURL: API_URL,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
});

export default {
    getServices() {
        return api.get('/api/services');
    },
    
    getMasters() {
        return api.get('/api/masters');
    },
    
    getAppointments() {
        return api.get('/api/appointments');
    },
    
    createAppointment(data) {
        return api.post('/api/appointments', data);
    },
    
    updateAppointment(id, data) {
        return api.put(`/api/appointments/${id}`, data);
    },
    
    deleteAppointment(id) {
        return api.delete(`/api/appointments/${id}`);
    },
    
    getTodayAppointments() {
        return api.get('/api/auto-service/today-appointments');
    },
    
    getCarHistory(carNumber) {
        return api.get(`/api/auto-service/car-history/${carNumber}`);
    },
    
    getMasterStats(masterId) {
        return api.get(`/api/auto-service/masters/${masterId}/stats`);
    },
    
    getAvailableSlots(masterId, date) {
        return api.get(`/api/auto-service/masters/${masterId}/available-slots/${date}`);
    }
};