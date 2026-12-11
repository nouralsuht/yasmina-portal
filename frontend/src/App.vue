<script setup>
import { ref, onMounted } from 'vue'
import { login, getCurrentUser ,logout } from './api.js'
import PropertyPrices from './PropertyPrices.vue'

const email = ref('')
const password = ref('')
const message = ref('')
const currentUser = ref(null)
onMounted(async () => {
  const token = sessionStorage.getItem('authToken')

  if (!token) return

  try {
    const user = await getCurrentUser(token)
    currentUser.value = user
    message.value = `Welcome back, ${user.name}`
  } catch (error) {
    if (error.response?.status === 401) {
      sessionStorage.removeItem('authToken')
      message.value = 'Please sign in again.'
    } else {
      message.value = 'Could not load your account.'
    }
  }
})

async function handleLogin() {
  message.value = ''

  try {
    const data = await login(email.value, password.value)
    sessionStorage.setItem('authToken', data.token)
    currentUser.value = await getCurrentUser(data.token)
    message.value = `Signed in as ${data.role}`
  } catch (error) {
    message.value = error.response?.data?.message ?? 'Sign in failed.'
  }
}
async function handleLogout() {
  const token = sessionStorage.getItem('authToken')

  try {
    await logout(token)
  } catch (error) {
    if (error.response?.status !== 401) {
      message.value = 'Could not sign out. Please try again.'
      return
    }
  }

  sessionStorage.removeItem('authToken')
  currentUser.value = null
  password.value = ''
  message.value = ''
}
</script>

<template>
<h1 v-if="currentUser">Welcome, {{ currentUser.name }}</h1>
<h1 v-else>Sign in</h1>
<button v-if="currentUser" type="button" @click="handleLogout">
  Logout
</button>
<PropertyPrices v-if="currentUser" />
<form v-if="!currentUser" @submit.prevent="handleLogin">
    <label for="email">Email</label>
    <input id="email" v-model="email" type="email" required />

    <label for="password">Password</label>
    <input id="password" v-model="password" type="password" required />

    <button type="submit">Sign in</button>
  </form>

  <p v-if="message">{{ message }}</p>
</template>