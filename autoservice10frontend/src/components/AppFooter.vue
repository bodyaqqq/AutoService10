<template>
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <h3 class="footer-title">AutoService Pro</h3>
          <p class="footer-text">Профессиональный ремонт и обслуживание автомобилей</p>
        </div>
        <div class="footer-section">
          <h4 class="footer-heading">Контакты</h4>
          <p class="footer-text">Телефон: +7 (495) 123-45-67</p>
          <p class="footer-text">Email: info@autoservice.pro</p>
        </div>
        <div class="footer-section">
          <h4 class="footer-heading">Часы работы</h4>
          <p class="footer-text">Пн-Пт: 09:00 - 20:00</p>
          <p class="footer-text">Сб-Вс: 10:00 - 18:00</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p class="copyright">© 2026 AutoService Pro. Все права защищены.</p>
      </div>
    </div>
  </footer>
</template>

<style scoped>
.footer {
  background: #0f172a;
  color: #94a3b8;
  padding: 48px 0 24px;
  margin-top: 10px;
}

.footer-content {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 40px;
  margin-bottom: 40px;
}

.footer-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: white;
  margin-bottom: 16px;
}

.footer-heading {
  font-size: 1rem;
  font-weight: 600;
  color: #e2e8f0;
  margin-bottom: 16px;
}

.footer-text {
  font-size: 0.875rem;
  line-height: 1.6;
  margin-bottom: 8px;
}

.footer-bottom {
  text-align: center;
  padding-top: 24px;
  border-top: 1px solid #1e293b;
}

.copyright {
  font-size: 0.75rem;
  color: #64748b;
}
</style>