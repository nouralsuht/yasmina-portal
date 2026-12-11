import { createApp } from 'vue'
import { createRouter, createWebHistory } from 'vue-router'
import App from './App.vue'
import PropertyPrices from './PropertyPrices.vue'
import PaymentReturn from './PaymentReturn.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', component: PropertyPrices },
    { path: '/payment/return', component: PaymentReturn },
  ],
})

createApp(App).use(router).mount('#app')