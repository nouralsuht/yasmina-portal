<script setup>
import { onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import { getPolicy, refreshPolicyPayment } from './api.js'

const route = useRoute()
const policy = ref(null)
const loading = ref(false)
const errorMessage = ref('')

async function loadPolicy() {
  loading.value = true
  errorMessage.value = ''

  try {
    const token = sessionStorage.getItem('authToken')
    policy.value = await getPolicy(route.params.id, token)
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? 'Could not load the policy.'
  } finally {
    loading.value = false
  }
}

async function refreshPolicy() {
  loading.value = true
  errorMessage.value = ''

  try {
    const token = sessionStorage.getItem('authToken')
    policy.value = await refreshPolicyPayment(policy.value.yasmina_policy_id, token)
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? 'Could not refresh the policy.'
  } finally {
    loading.value = false
  }
}

onMounted(loadPolicy)
</script>

<template>
  <section>
    <RouterLink to="/policies">Back to policies</RouterLink>
    <p v-if="loading" role="status">Loading policy…</p>
    <p v-if="errorMessage" role="alert">{{ errorMessage }}</p>

    <template v-if="policy">
      <h2>Policy #{{ policy.id }}</h2>
      <p>Customer: {{ policy.customer_name }}</p>
      <p>Insurer: {{ policy.insurance_provider }}</p>
      <p>Status: {{ policy.status === 'paid' ? 'Paid' : 'Awaiting payment' }}</p>
      <p>Price: {{ policy.price }} SAR</p>
      <p>Start date: {{ policy.start_date }}</p>

      <button type="button" :disabled="loading" @click="refreshPolicy">
        Refresh
      </button>

      <ul>
        <li v-if="policy.policy_url">
          <a :href="policy.policy_url" target="_blank" rel="noopener noreferrer">
            View policy PDF
          </a>
        </li>
        <li v-if="policy.invoice_url">
          <a :href="policy.invoice_url" target="_blank" rel="noopener noreferrer">
            View invoice PDF
          </a>
        </li>
      </ul>
    </template>
  </section>
</template>