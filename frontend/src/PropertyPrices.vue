<script setup>
import { ref } from 'vue'
import { getPropertyPrices } from './api.js'
import { useRouter } from 'vue-router'
import { getQuote, saveQuote } from './quote.js'

const router = useRouter()
const quote = getQuote()
const propertyCost = ref(quote?.costs.property_cost ?? '')
const contentsCost = ref(quote?.costs.contents_cost ?? '')
const offers = ref(quote?.offers ?? [])
const errorMessage = ref('')
const isLoading = ref(false)
const quotedCosts = ref(quote?.costs ?? null)

function selectOffer(offer) {
  saveQuote(quotedCosts.value, offers.value, offer)
  router.push('/policies/create')
}

async function comparePrices() {
  sessionStorage.removeItem('quote')
  quotedCosts.value = null
  errorMessage.value = ''
  offers.value = []

  const costs = {}

  if (propertyCost.value !== '') {
    costs.property_cost = propertyCost.value
  }

  if (contentsCost.value !== '') {
    costs.contents_cost = contentsCost.value
  }

  if (Object.keys(costs).length === 0) {
    errorMessage.value = 'Enter a property value or a contents value.'
    return
  }

  const token = sessionStorage.getItem('authToken')
  isLoading.value = true

  try {
    offers.value = await getPropertyPrices(costs, token)
    quotedCosts.value = costs
    
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? 'Could not load prices.'
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <section  class="page-panel">
    <h2>Compare property insurance prices</h2>

    <form @submit.prevent="comparePrices" class="stacked-form">
      <label for="property-cost">Property value</label>
      <input id="property-cost" v-model.number="propertyCost"
        type="number" min="0.01" step="0.01" />

      <label for="contents-cost">Contents value</label>
      <input id="contents-cost" v-model.number="contentsCost"
        type="number" min="0.01" step="0.01" />

      <button type="submit" :disabled="isLoading">
        {{ isLoading ? 'Loading prices…' : 'Compare prices' }}
      </button>
    </form>

    <p v-if="errorMessage" role="alert">{{ errorMessage }}</p>
<div class="offer-grid" v-if="offers.length">
    <article v-for="offer in offers" :key="offer.provider" >
      <img :src="offer.logo" :alt="offer.name" width="80" />
      <h3>{{ offer.name }}</h3>
      <p>Price: {{ offer.price }}</p>
      <p v-if="offer.deductible_percentage !== null">
        Deductible: {{ offer.deductible_percentage }}%
      </p>
      <p v-if="offer.minimum_deductible !== null">
        Minimum deductible: {{ offer.minimum_deductible }}
      </p>

      <ul>
        <li v-for="benefit in offer.benefits" :key="benefit">{{ benefit }}</li>
      </ul>
      <button type="button" @click="selectOffer(offer)">Select offer</button>
    </article>
    </div>
  </section>
</template>
