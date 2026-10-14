<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@stores/AuthStore.mjs'
import logo from '@/assets/LOGO.png'

const router = useRouter()
const authStore = useAuthStore()

const email = ref('')
const password = ref('')
const remember = ref(false)
const errorMessage = ref('')
const loading = ref(false)

const failedAttempts = ref(0)
const isLocked = ref(false)
const secondsLeft = ref(0)

function startLock(seconds) {
  isLocked.value = true
  secondsLeft.value = seconds
  failedAttempts.value = 0
  errorMessage.value = ''

  const timer = setInterval(() => {
    secondsLeft.value--

    if (secondsLeft.value <= 0) {
      clearInterval(timer)
      isLocked.value = false
    }
  }, 1000)
}

async function handleLogin() {
  if (isLocked.value) return

  errorMessage.value = ''
  loading.value = true

  try {
    await authStore.login(email.value, password.value, remember.value)
    failedAttempts.value = 0
    router.push('/dashboard')
  } catch (error) {
    password.value = ''

    if (error.response && error.response.status === 429) {
      startLock(30)
    } else if (error.response && error.response.status === 422) {
      failedAttempts.value++

      if (failedAttempts.value >= 5) {
        startLock(30)
      } else {
        const errors = error.response.data.errors
        errorMessage.value = errors?.email?.[0] ?? 'Invalid login credentials.'
      }
    } else {
      errorMessage.value = 'Login failed. Please try again later.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="flex min-h-screen items-center justify-center bg-gray-50 p-4">
    <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
      <div class="flex flex-col items-center">
        <img :src="logo" alt="TechBay" class="w-100 h-auto p-5" />
        <p class="text-sm text-gray-500">Warehouse Management System (WMS)</p>
      </div>

      <div class="mt-6 text-center">
        <h1 class="text-xl font-bold text-[#1e3a5f]">Sign in</h1>
        <p class="mt-1 text-sm text-gray-500">Enter your login details</p>
      </div>

      <div v-if="isLocked" class="mt-4 rounded-md bg-amber-50 px-4 py-2 text-sm text-amber-800">
        Too many failed attempts. Try again in {{ secondsLeft }} seconds.
      </div>

      <div v-if="errorMessage" class="mt-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded text-sm">
        {{ errorMessage }}
      </div>

      <p v-if="failedAttempts > 0" class="mt-2 text-center text-xs text-gray-500">
        {{ 5 - failedAttempts }} attempt(s) left before the form is locked.
      </p>

      <div class="mt-6 space-y-4">
        <div>
          <label for="email" class="block text-sm font-semibold text-gray-700">
            Email
          </label>
          <input id="email" v-model="email" type="text" autocomplete="email" :disabled="isLocked"
            class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-[#1e3a5f] focus:outline-none focus:ring-1 focus:ring-[#1e3a5f] disabled:bg-gray-50"
            @keyup.enter="handleLogin" />
        </div>

        <div>
          <label for="password" class="block text-sm font-semibold text-gray-700">
            Password
          </label>
          <input id="password" v-model="password" type="password" autocomplete="current-password" :disabled="isLocked"
            class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-[#1e3a5f] focus:outline-none focus:ring-1 focus:ring-[#1e3a5f] disabled:bg-gray-50"
            @keyup.enter="handleLogin" />
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
          <input v-model="remember" type="checkbox" :disabled="isLocked" class="h-4 w-4 rounded border-gray-300" />
          Remember me
        </label>

        <button type="button" :disabled="loading || isLocked"
          class="w-full rounded-md bg-sky-700 py-2.5 font-medium text-white hover:bg-sky-700 disabled:opacity-60"
          @click="handleLogin">
          {{ loading ? 'Signing in...' : 'Sign in' }}
        </button>
      </div>
    </div>
  </div>
</template>
<route lang="yaml">
meta:
  title: Sign in
</route>