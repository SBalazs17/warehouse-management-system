import { createApp } from 'vue'
import { createPinia } from 'pinia'
import { router } from '@/router/index.js'
import { plugin, defaultConfig } from '@formkit/vue'
import { useAuthStore } from '@stores/AuthStore.mjs'

import App from '@/App.vue'

import '@assets/main.css'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)
app.use(plugin, defaultConfig({
  config: {
    classes: {
      label: 'block text-xs text-slate-500 mb-0.5',
      outer: 'mb-0',
      inner: 'border-0 shadow-none',
      input: 'w-full bg-slate-50 border border-slate-200 rounded-md px-2 py-1 text-sm text-slate-900 focus:outline-none focus:border-sky-500 focus:bg-white',
      select: 'border border-slate-200 bg-white rounded-lg p-2 w-full font-medium focus:outline-none focus:border-slate-400',
      textarea: 'border border-slate-200 bg-white rounded-lg p-2 w-full font-medium focus:outline-none focus:border-slate-400 min-h-[100px]',
      messages: 'text-red-500 text-xs mt-1 list-none p-0 font-medium',
      submit: 'hidden'
    }
  }
}))

const authStore = useAuthStore()

if (authStore.token) {
  authStore.fetchUser().finally(() => {
    app.mount('#app')
  })
} else {
  app.mount('#app')
}
