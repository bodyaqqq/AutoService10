import { createRouter, createWebHistory } from 'vue-router'
import ServicesView from '../views/ServicesView.vue'
import MastersView from '../views/MastersView.vue'
import AppointmentsView from '../views/AppointmentsView.vue'
import CreateAppointment from '../views/CreateAppointment.vue'
import TodayAppointments from '../views/TodayAppointments.vue'
import CarHistory from '../views/CarHistory.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      redirect: '/services'
    },
    {
      path: '/services',
      name: 'services',
      component: ServicesView,
      meta: { title: 'Услуги' }
    },
    {
      path: '/masters',
      name: 'masters',
      component: MastersView,
      meta: { title: 'Мастера' }
    },
    {
      path: '/appointments',
      name: 'appointments',
      component: AppointmentsView,
      meta: { title: 'Записи' }
    },
    {
      path: '/create',
      name: 'create',
      component: CreateAppointment,
      meta: { title: 'Новая запись' }
    },
    {
      path: '/today',
      name: 'today',
      component: TodayAppointments,
      meta: { title: 'Записи на сегодня' }
    },
    {
      path: '/history',
      name: 'history',
      component: CarHistory,
      meta: { title: 'История ремонтов' }
    }
  ]
})

router.beforeEach((to, from, next) => {
  document.title = `${to.meta.title || 'AutoService Pro'} | Автосервис`
  next()
})

export default router