<script setup>
import { onMounted, ref } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { refreshPolicyPayment } from './api.js'

const policyId = useRoute().query.yasmina_policy_id
const validId = typeof policyId === 'string' && /^[1-9]\d*$/.test(policyId)
const policy = ref(null)
const errorMessage = ref('')
const checking = ref(false)

async function checkPayment() {
  if (!validId) {
    errorMessage.value = 'The return link is missing a valid policy number.'
    return
  }

  checking.value = true
  errorMessage.value = ''
  try {
    const token = sessionStorage.getItem('authToken')
    policy.value = await refreshPolicyPayment(policyId, token)
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? 'Could not verify payment.'
  } finally {
    checking.value = false
  }
}

onMounted(checkPayment)
</script>

<template>
  <section class="page-panel payment-result">
    <div role="status">
      <h2 v-if="checking">Checking payment…</h2>
      <template v-else-if="errorMessage">
        <h2>Payment not verified</h2>
        <p>{{ errorMessage }}</p>
      </template>
      <template v-else-if="policy?.status === 'paid'">
        <span class="payment-check" aria-hidden="true">✓</span>
        <h2>Payment successful</h2>
        <p>Payment confirmed for <strong>policy #{{ policy.id }}</strong>.</p>
      </template>
      <template v-else-if="policy">
        <h2>Payment pending</h2>
        <p>Payment for policy #{{ policy.id }} is still pending.</p>
      </template>
    </div>
    <button v-if="validId && !checking && policy?.status !== 'paid'" @click="checkPayment">
      Check again
    </button>
    <RouterLink v-if="policy" class="payment-details" :to="'/policies/' + policy.id">
      View policy details
    </RouterLink>
    <RouterLink to="/">Back to portal</RouterLink>
  </section>
</template>
