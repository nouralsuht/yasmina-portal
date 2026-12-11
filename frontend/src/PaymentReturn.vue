<script setup>
import { onMounted, ref } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { refreshPolicyPayment } from './api.js'

const route = useRoute()
const message = ref('Checking payment…')

onMounted(async () => {
  const policyId = route.query.yasmina_policy_id

  if (typeof policyId !== 'string' || !/^[1-9]\d*$/.test(policyId)) {
    message.value = 'The return link is missing a valid policy number.'
    return
  }

  try {
    const token = sessionStorage.getItem('authToken')
    const policy = await refreshPolicyPayment(policyId, token)

    message.value = policy.status === 'paid'
      ? `Payment confirmed for policy #${policy.id}.`
      : `Payment is still pending for policy #${policy.id}.`
  } catch (error) {
    message.value = error.response?.data?.message ?? 'Could not verify payment.'
  }
})
</script>

<template>
  <h2>Payment status</h2>
  <p role="status">{{ message }}</p>
  <RouterLink to="/">Back to portal</RouterLink>
</template>