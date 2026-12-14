<script setup>
import { onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import { currentUser } from "./auth.js";
import { getPolicy, refreshPolicyPayment } from "./api.js";

const route = useRoute();
const policy = ref(null);
const loading = ref(false);
const errorMessage = ref("");

async function loadPolicy() {
  loading.value = true;
  errorMessage.value = "";

  try {
    const token = sessionStorage.getItem("authToken");
    policy.value = await getPolicy(route.params.id, token);
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? "Could not load the policy.";
  } finally {
    loading.value = false;
  }
}

async function refreshPolicy() {
  loading.value = true;
  errorMessage.value = "";

  try {
    const token = sessionStorage.getItem("authToken");
    const updatedPolicy = await refreshPolicyPayment(
      policy.value.yasmina_policy_id,
      token
    );
    policy.value = { ...policy.value, ...updatedPolicy };
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? "Could not refresh the policy.";
  } finally {
    loading.value = false;
  }
}

onMounted(loadPolicy);
</script>

<template>
  <section class="page-panel">
    <RouterLink to="/policies">Back to policies</RouterLink>
    <p v-if="loading" role="status">Loading policy…</p>
    <p v-if="errorMessage" role="alert">{{ errorMessage }}</p>

    <template v-if="policy">
      <header class="policy-heading">
        <h2>Policy #{{ policy.id }}</h2>
        <span class="policy-status" :class="{ 'is-paid': policy.status === 'paid' }">
          {{ policy.status === "paid" ? "Paid" : "Awaiting payment" }}
        </span>
      </header>
      <p>Customer: {{ policy.customer_name }}</p>
      <p>Insurer: {{ policy.insurance_provider }}</p>
      <p>Status: {{ policy.status === "paid" ? "Paid" : "Awaiting payment" }}</p>
      <p>Price: {{ policy.price }} SAR</p>
      <p>Start date: {{ policy.start_date }}</p>
      <p>Created: {{ policy.created_at }}</p>
      <p>Issued by user #{{ policy.agent_id }}</p>
      <p>Yasmina policy ID: {{ policy.yasmina_policy_id }}</p>

      <p v-if="policy.property_cost !== null">
        Property value: {{ policy.property_cost }} SAR
      </p>
      <p v-if="policy.contents_cost !== null">
        Contents value: {{ policy.contents_cost }} SAR
      </p>

      <div
        v-if="!loading && currentUser?.role === 'agent' && policy.status === 'awaiting_payment' && policy.payment_link"
        class="payment-action"
      >
        <a :href="policy.payment_link" referrerpolicy="no-referrer">Complete Payment</a>
      </div>

      <section  class="policy-group"
        v-for="group in [
          { title: 'Customer details', fields: policy.personal_details },
          { title: 'Building details', fields: policy.building_details },
          { title: 'Property address', fields: policy.address },
        ]"
        :key="group.title"
      >
        <h3>{{ group.title }}</h3>
        <dl class="policy-fields">
          <div v-for="(value, key) in group.fields ?? {}" :key="key">
            <dt>{{ key.replace(/_/g, " ") }}</dt>
            <dd>{{ value ?? "—" }}</dd>
          </div>
        </dl>
      </section>
      <button type="button" :disabled="loading" @click="refreshPolicy">Refresh</button>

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
<style scoped>
.payment-action {
  grid-column: 1 / -1;
  margin-top: 16px;
}

.payment-action a {
  display: inline-block;
  padding: 10px 18px;
  border-radius: 8px;
  background: var(--teal);
  color: white;
  font-weight: 600;
  text-decoration: none;
}

.payment-action a:hover {
  background: var(--teal-dark);
}

.policy-fields > div {
  display: grid;
  grid-template-columns: minmax(8rem, 1fr) 2fr;
  gap: 0.5rem;
  padding: 0.5rem 0;
  border-bottom: 1px solid #d5dce8;
}

.policy-fields dt {
  font-weight: 600;
}

.policy-fields dd {
  margin: 0;
  overflow-wrap: anywhere;
}

@media (max-width: 480px) {
  .policy-fields > div {
    grid-template-columns: 1fr;
    gap: 0.2rem;
  }
}.policy-heading {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 0.5rem 1rem;
  margin-block: 1rem;
}

.policy-heading h2 {
  margin: 0;
}

.policy-status {
  padding: 0.25rem 0.65rem;
  border-radius: 999px;
  background: #fff0cc;
  color: #714500;
  font-size: 0.875rem;
  font-weight: 600;
}

.policy-status.is-paid {
  background: #dcf5e7;
  color: #14643a;
}

.policy-group {
  margin-block: 1rem;
  padding: 1rem;
  border: 1px solid #d5dce8;
  border-radius: 0.75rem;
  background: #f8faff;
}

.policy-group h3 {
  margin-top: 0;
}
</style>
