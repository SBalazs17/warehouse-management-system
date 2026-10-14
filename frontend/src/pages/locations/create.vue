<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import BaseLayout from '@/layouts/BaseLayout.vue'
import { api } from '@utils/http.mjs'
import { useLocationStore } from '@stores/LocationStore.mjs'

const router = useRouter()
const locationStore = useLocationStore()

const warehouses = ref([])
const errorMessage = ref('')
const saving = ref(false)

const form = ref({
  warehouse_id: '',
  zone: '',
  code: '',
  is_occupied: false
})

async function loadWarehouses() {
  const response = await api.get('warehouses')
  warehouses.value = response.data.data ?? response.data
}

async function save() {
  errorMessage.value = ''
  saving.value = true
  try {
    await locationStore.locationPost(form.value)
    router.push('/locations')
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? 'Could not save the location.'
  } finally {
    saving.value = false
  }
}

onMounted(loadWarehouses)
</script>

<template>
  <BaseLayout>
    <div class="flex items-center gap-3">
      <RouterLink to="/locations" class="text-sm text-gray-500 hover:text-gray-800">← Locations</RouterLink>
    </div>

    <h1 class="mt-2 text-2xl font-bold text-gray-800">New location</h1>

    <div v-if="errorMessage" class="mt-4 rounded-md bg-red-50 px-4 py-2 text-sm text-red-600">
      {{ errorMessage }}
    </div>

    <div class="mt-6 max-w-md space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Warehouse</label>
        <select v-model="form.warehouse_id" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
          <option value="" disabled>Select warehouse...</option>
          <option v-for="wh in warehouses" :key="wh.id" :value="wh.id">{{ wh.name }}</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Zone</label>
        <input v-model="form.zone" type="text" maxlength="5" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm" />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Code</label>
        <input v-model="form.code" type="text" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm" />
      </div>

      <label class="flex items-center gap-2 text-sm text-gray-700">
        <input v-model="form.is_occupied" type="checkbox" class="h-4 w-4" />
        Reserved
      </label>

      <button
        type="button"
        :disabled="saving"
        class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900 disabled:opacity-60"
        @click="save"
      >
        {{ saving ? 'Saving...' : 'Save' }}
      </button>
    </div>
  </BaseLayout>
</template>