import { ref } from 'vue'
import { getCurrentUser } from './api.js'

export const currentUser = ref(null)

export async function restoreUser() {
  const token = sessionStorage.getItem('authToken')

  if (!token) {
    currentUser.value = null
    return null
  }

  if (currentUser.value) {
    return currentUser.value
  }

  try {
    currentUser.value = await getCurrentUser(token)
    return currentUser.value
  } catch (error) {
    if (error.response?.status === 401) {
      sessionStorage.removeItem('authToken')
      currentUser.value = null
      return null
    }

    throw error
  }
}