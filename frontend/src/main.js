import { createApp } from 'vue'
import { createRouter, createWebHistory } from 'vue-router'
import App from './App.vue'
import PropertyPrices from './PropertyPrices.vue'
import PolicyForm from './PolicyForm.vue'
import { getQuote } from './quote.js'
import PaymentReturn from './PaymentReturn.vue'
import Policies from './Policies.vue'
import PolicyDetails from './PolicyDetails.vue'
import PolicyReport from './PolicyReport.vue'
import SignIn from './SignIn.vue'
import { restoreUser } from './auth.js'
import './main.css'

const router = createRouter({
    history: createWebHistory(),
    scrollBehavior: (to, from, savedPosition) => savedPosition || { top: 0 },
    routes: [
        { path: '/', component: PropertyPrices, meta: { agentOnly: true } },
        { path: '/payment/return', component: PaymentReturn },
        { path: '/policies', component: Policies },
        {
            path: '/policies/create',
            component: PolicyForm,
            meta: { agentOnly: true },
            beforeEnter: () => {
                const quote = getQuote()
                if (!quote?.offer) return '/'
                if (quote.policyId) return '/policies/' + quote.policyId
            },
            props: () => {
                const { offer, costs } = getQuote()
                return { offer, costs }
            },
        },
        { path: '/policies/:id', component: PolicyDetails },

        { path: '/login', name: 'login', component: SignIn },
        { path: '/reports', component: PolicyReport, meta: { managerOnly: true } },
    ],
})
router.beforeEach(async (to) => {
  if (to.name === 'login') {
    return true
  }

  const user = await restoreUser().catch(() => null)

  if (!user) {
    return {
      name: 'login',
      query: { redirect: to.fullPath },
    }
  }

  if ((to.meta.managerOnly && user.role !== 'manager') ||
      (to.meta.agentOnly && user.role !== 'agent')) {
    return '/policies'
  }

  return true
})
createApp(App).use(router).mount('#app')
