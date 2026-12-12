<script setup>
import { inject, onMounted, ref } from 'vue'
import { getPolicyReport } from './api.js'

const currentUser = inject('currentUser')
const report = ref(null)
const loading = ref(false)
const errorMessage = ref('')

onMounted(async () => {
  if (currentUser.value?.role !== 'manager') return

  loading.value = true

  try {
    const token = sessionStorage.getItem('authToken')
    report.value = await getPolicyReport(token)
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? 'Could not load the report.'
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <section class="page-panel">
    <h2>Policy report</h2>

    <p v-if="currentUser?.role !== 'manager'">This report is only available to managers.</p>
    <p v-else-if="loading" role="status">Loading report…</p>
    <p v-else-if="errorMessage" role="alert">{{ errorMessage }}</p>
<div v-else-if="report" class="report-table">
  <table>
    <thead>
      <tr>
        <th scope="col">Agent</th>
        <th scope="col">Issued</th>
        <th scope="col">Paid</th>
        <th scope="col">Total paid (SAR)</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="agent in report" :key="agent.agent_id">
        <th scope="row">{{ agent.agent_name }}</th>
        <td>{{ agent.issued_count }}</td>
        <td>{{ agent.paid_count }}</td>
        <td>{{ Number(agent.paid_total).toFixed(2) }}</td>
      </tr>
    </tbody>
  </table>
</div>
    
  </section>
</template>

<style scoped>
.report-table {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th,
td {
  padding: 0.65rem;
  text-align: start;
  border-bottom: 1px solid #d5dce8;
}
</style>