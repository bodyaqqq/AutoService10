<template>
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <router-link class="navbar-brand" to="/">
        <span class="brand-icon">⚡</span>
        AutoService Pro
      </router-link>
      
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <router-link class="nav-link" to="/services">Услуги</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/masters">Мастера</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/appointments">Записи</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/today">Сегодня</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/history">История</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link btn btn-primary ms-2" to="/create">
              Записаться
            </router-link>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { RouterLink } from 'vue-router'
</script>

<style scoped>
.navbar {
  background: white;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  padding: 16px 0;
}

.navbar-brand {
  font-size: 1.5rem;
  font-weight: 700;
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.brand-icon {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-right: 4px;
}

.nav-link {
  color: #475569;
  font-weight: 500;
  margin: 0 8px;
  transition: color 0.3s ease;
}

.nav-link:hover {
  color: #2563eb;
}

.nav-link.router-link-active {
  color: #2563eb;
}

.nav-link.btn {
  color: white;
  margin-left: 16px;
  padding: 8px 20px;
}

.nav-link.btn:hover {
  color: white;
  transform: translateY(-2px);
}
</style>