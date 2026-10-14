import { api } from '@utils/http.mjs'
import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const token = ref(localStorage.getItem('token') || sessionStorage.getItem('token') || null)

  const isLoggedIn = computed(() => token.value !== null)

  function setToken(newToken, remember) {
    token.value = newToken

    if (remember) {
      localStorage.setItem('token', newToken)
      sessionStorage.removeItem('token')
    } else {
      sessionStorage.setItem('token', newToken)
      localStorage.removeItem('token')
    }

    api.defaults.headers.common['Authorization'] = `Bearer ${newToken}`
  }

  function clearToken() {
    token.value = null
    user.value = null
    localStorage.removeItem('token')
    sessionStorage.removeItem('token')
    delete api.defaults.headers.common['Authorization']
  }

  async function login(email, password, remember = false) {
    const response = await api.post('login', { email, password })
    setToken(response.data.token, remember)
    user.value = response.data.user
    return response.data
  }

  async function fetchUser() {
    const response = await api.get('me')
    user.value = response.data.data ?? response.data
    return user.value
  }

  async function logout() {
    try {
      await api.post('logout')
    } finally {
      clearToken()
    }
  }

  return { user, token, isLoggedIn, login, fetchUser, logout, setToken, clearToken }
})