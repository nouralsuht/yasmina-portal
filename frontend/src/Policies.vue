<script setup>
import { inject, onMounted, ref } from "vue";
import { getPolicies } from "./api.js";

const currentUser = inject("currentUser");
const search = ref("");
const status = ref("");
const agentId = ref("");
const policies = ref([]);
const meta = ref(null);
const loading = ref(false);
const errorMessage = ref("");

let appliedFilters = {};

function applyFilters() {
  appliedFilters = {
    search: search.value || undefined,
    status: status.value || undefined,
    agent_id:
      currentUser.value?.role === "manager" ? agentId.value || undefined : undefined,
  };

  return loadPolicies(1);
}

async function loadPolicies(page = 1) {
  loading.value = true;
  errorMessage.value = "";

  try {
    const token = sessionStorage.getItem("authToken");
    const result = await getPolicies({ ...appliedFilters, page }, token);

    policies.value = result.data;
    meta.value = result.meta;
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? "Could not load policies.";
  } finally {
    loading.value = false;
  }
}

onMounted(() => loadPolicies());
</script>

<template>
  <section class="page-panel">
    <h2>Policies</h2>

    <form @submit.prevent="applyFilters">
      <label>
        Customer name or policy ID
        <input v-model.trim="search" type="search" />
      </label>

      <label>
        Status
        <select v-model="status">
          <option value="">All statuses</option>
          <option value="paid">Paid</option>
          <option value="awaiting_payment">Awaiting payment</option>
        </select>
      </label>

      <label v-if="currentUser?.role === 'manager'">
        Agent ID
        <input v-model="agentId" type="number" min="1" />
      </label>

      <button :disabled="loading">Apply filters</button>
    </form>

    <p v-if="loading" role="status">Loading policies…</p>
    <p v-else-if="errorMessage" role="alert">{{ errorMessage }}</p>
    <p v-else-if="!policies.length">No policies found.</p>

    <template v-else>
    <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th scope="col">Policy ID</th>
            <th scope="col">Customer</th>
            <th scope="col">Insurer</th>
            <th scope="col">Status</th>
            <th scope="col">Price (SAR)</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="policy in policies" :key="policy.id">
            <td>
              <RouterLink :to="`/policies/${policy.id}`">
                {{ policy.id }}
              </RouterLink>
            </td>
            <td>{{ policy.customer_name }}</td>
            <td>{{ policy.insurance_provider }}</td>
            <td>{{ policy.status === "paid" ? "Paid" : "Awaiting payment" }}</td>
            <td>{{ policy.price }}</td>
          </tr>
        </tbody>
      </table>
      </div>

      <nav v-if="meta && meta.last_page > 1" aria-label="Policy pages">
        <button
          :disabled="meta.current_page <= 1"
          @click="loadPolicies(meta.current_page - 1)"
        >
          Previous
        </button>
        <span> Page {{ meta.current_page }} of {{ meta.last_page }} </span>
        <button
          :disabled="meta.current_page >= meta.last_page"
          @click="loadPolicies(meta.current_page + 1)"
        >
          Next
        </button>
      </nav>
    </template>
  </section>
</template>
<style scoped>
form {
  display: flex;
  flex-wrap: wrap;
  align-items: end;
  gap: 0.75rem;
}

form label {
  display: grid;
  gap: 0.25rem;
}

.table-scroll {
  max-width: 100%;
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th,
td {
  padding: 0.5rem;
  text-align: start;
}
</style>