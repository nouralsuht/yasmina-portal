import { createApp } from 'vue'
import { createRouter, createWebHistory } from 'vue-router'
import App from './App.vue'
import PropertyPrices from './PropertyPrices.vue'
import PaymentReturn from './PaymentReturn.vue'
import Policies from './Policies.vue'
import PolicyDetails from './PolicyDetails.vue'
import PolicyReport from './PolicyReport.vue'
import SignIn from './SignIn.vue'
import { restoreUser } from './auth.js'
import './main.css'

const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', component: PropertyPrices },
        { path: '/payment/return', component: PaymentReturn },
        { path: '/policies', component: Policies },
        { path: '/policies/:id', component: PolicyDetails },

        { path: '/login', name: 'login', component: SignIn },
        { path: '/reports', component: PolicyReport, meta: { managerOnly: true } },
    ],
})
router.beforeEach(async (to) => {
    if (to.name === 'login') return

    let user

    try {
        user = await restoreUser()
    } catch {
        return { name: 'login', query: { redirect: to.fullPath } }
    }

    if (!user) {
        return { name: 'login', query: { redirect: to.fullPath } }
    }

    if (to.meta.managerOnly && user.role !== 'manager') {
        return '/policies'
    }
})

createApp(App).use(router).mount('#app')