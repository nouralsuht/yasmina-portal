<script setup>
import { provide, ref } from 'vue'
import { useRouter } from 'vue-router'
import { logout } from './api.js'
import { currentUser } from './auth.js'

const router = useRouter()
const message = ref('')

provide('currentUser', currentUser)

async function handleLogout() {
  const token = sessionStorage.getItem('authToken')
  message.value = ''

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
  await router.replace('/login')
}
</script>

<template>
  <h1 v-if="currentUser">
    Welcome, {{ currentUser.name }}
    <span v-if="currentUser.role === 'manager'" class="manager-badge">Manager</span>
  </h1>

  <nav v-if="currentUser" aria-label="Portal navigation" class="portal-nav">
    <RouterLink v-if="currentUser.role === 'agent'" to="/">Compare prices</RouterLink>
    <RouterLink to="/policies">Policies</RouterLink>
    <RouterLink v-if="currentUser.role === 'manager'" to="/reports">
      Reports
    </RouterLink>
    <button type="button" @click="handleLogout">Logout</button>
  </nav>

  <p v-if="message" role="alert">{{ message }}</p>
  <RouterView />
</template>
