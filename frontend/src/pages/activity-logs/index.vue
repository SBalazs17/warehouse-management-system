<script setup>
import { ref, computed, onMounted } from 'vue'
import BaseLayout from '@/layouts/BaseLayout.vue'
import { api } from '@utils/http.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'

const authStore = useAuthStore()

const logs = ref([])
const users = ref([])
const loading = ref(true)
const errorMessage = ref('')

const filters = ref({
  user_id: '',
  action: '',
  model_type: ''
})

const search = ref('')
const openId = ref(null)
const visibleCount = ref(50)

const canView = computed(() =>
  ['admin', 'manager', 'warehouse_manager'].includes(authStore.user?.role)
)

const actions = computed(() => {
  const list = []

  for (const log of logs.value) {
    if (log.action && !list.includes(log.action)) {
      list.push(log.action)
    }
  }

  return list.sort()
})

const modelTypes = computed(() => {
  const list = []

  for (const log of logs.value) {
    if (log.model_type && !list.includes(log.model_type)) {
      list.push(log.model_type)
    }
  }

  return list.sort()
})

const filteredLogs = computed(() => {
  const text = search.value.trim().toLowerCase()

  if (!text) return logs.value

  return logs.value.filter(
    (log) =>
      (log.description && log.description.toLowerCase().includes(text)) ||
      (log.user?.name && log.user.name.toLowerCase().includes(text))
  )
})

const visibleLogs = computed(() => filteredLogs.value.slice(0, visibleCount.value))

async function loadLogs() {
  loading.value = true
  errorMessage.value = ''

  try {
    const params = {}

    if (filters.value.user_id) params.user_id = filters.value.user_id
    if (filters.value.action) params.action = filters.value.action
    if (filters.value.model_type) params.model_type = filters.value.model_type

    const response = await api.get('activity-logs', { params })
    logs.value = response.data.data ?? response.data
    visibleCount.value = 50
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? 'Could not load the activity log.'
  } finally {
    loading.value = false
  }
}

async function loadUsers() {
  try {
    const response = await api.get('users')
    users.value = response.data.data ?? response.data
  } catch {
    users.value = []
  }
}

function clearFilters() {
  filters.value = { user_id: '', action: '', model_type: '' }
  search.value = ''
  loadLogs()
}

function toggleRow(log) {
  openId.value = openId.value === log.id ? null : log.id
}

function hasValues(log) {
  return Boolean(log.old_values || log.new_values)
}

function formatValues(values) {
  if (!values) return '-'
  return JSON.stringify(values, null, 2)
}

function showMore() {
  visibleCount.value = visibleCount.value + 50
}

onMounted(() => {
  if (!canView.value) {
    loading.value = false
    return
  }

  loadUsers()
  loadLogs()
})
</script>

<template>
  <BaseLayout>
    <h1 class="text-2xl font-bold">Activity Log</h1>
    <p class="mt-1 text-sm">Every important action recorded by the system.</p>

    <div v-if="!canView" class="mt-6 rounded-lg border p-4 text-sm">
      You are not allowed to view the activity log.
    </div>

    <template v-else>
      <div class="mt-6 rounded-lg border p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
          <div>
            <label class="mb-1 block text-sm">User</label>
            <select
              v-model="filters.user_id"
              class="w-full rounded-md border p-2 text-sm"
              @change="loadLogs"
            >
              <option value="">All users</option>
              <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }}</option>
            </select>
          </div>

          <div>
            <label class="mb-1 block text-sm">Action</label>
            <select
              v-model="filters.action"
              class="w-full rounded-md border p-2 text-sm"
              @change="loadLogs"
            >
              <option value="">All actions</option>
              <option v-for="action in actions" :key="action" :value="action">{{ action }}</option>
            </select>
          </div>

          <div>
            <label class="mb-1 block text-sm">Model</label>
            <select
              v-model="filters.model_type"
              class="w-full rounded-md border p-2 text-sm"
              @change="loadLogs"
            >
              <option value="">All models</option>
              <option v-for="model in modelTypes" :key="model" :value="model">{{ model }}</option>
            </select>
          </div>

          <div>
            <label class="mb-1 block text-sm">Search</label>
            <input
              v-model="search"
              type="text"
              placeholder="Description or user..."
              class="w-full rounded-md border p-2 text-sm"
            />
          </div>
        </div>

        <button type="button" class="mt-4 rounded-md border px-4 py-2 text-sm" @click="clearFilters">
          Clear filters
        </button>
      </div>

      <div v-if="errorMessage" class="mt-4 rounded-md border p-3 text-sm">
        {{ errorMessage }}
      </div>

      <p v-if="loading" class="mt-6 text-sm">Loading...</p>

      <template v-else>
        <p class="mt-6 text-sm">{{ filteredLogs.length }} entries</p>

        <div class="mt-2 overflow-x-auto rounded-lg border">
          <table class="w-full text-sm">
            <thead>
              <tr class="text-left text-xs uppercase tracking-wide">
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">User</th>
                <th class="px-4 py-3">Action</th>
                <th class="px-4 py-3">Model</th>
                <th class="px-4 py-3">Description</th>
              </tr>
            </thead>
            <tbody>
              <template v-for="log in visibleLogs" :key="log.id">
                <tr class="border-t" @click="toggleRow(log)">
                  <td class="whitespace-nowrap px-4 py-3">{{ log.created_at }}</td>
                  <td class="px-4 py-3">{{ log.user?.name ?? 'System' }}</td>
                  <td class="px-4 py-3">{{ log.action }}</td>
                  <td class="px-4 py-3">
                    {{ log.model_type ?? '-' }}
                    <span v-if="log.model_id">#{{ log.model_id }}</span>
                  </td>
                  <td class="px-4 py-3">{{ log.description }}</td>
                </tr>

                <tr v-if="openId === log.id && hasValues(log)" class="border-t">
                  <td colspan="5" class="px-4 py-3">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                      <div>
                        <p class="text-xs uppercase tracking-wide">Old values</p>
                        <pre class="mt-1 overflow-x-auto rounded-md border p-2 text-xs">{{ formatValues(log.old_values) }}</pre>
                      </div>
                      <div>
                        <p class="text-xs uppercase tracking-wide">New values</p>
                        <pre class="mt-1 overflow-x-auto rounded-md border p-2 text-xs">{{ formatValues(log.new_values) }}</pre>
                      </div>
                    </div>
                  </td>
                </tr>
              </template>

              <tr v-if="filteredLogs.length === 0" class="border-t">
                <td colspan="5" class="px-4 py-3">No entries found.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <button
          v-if="visibleLogs.length < filteredLogs.length"
          type="button"
          class="mt-4 rounded-md border px-4 py-2 text-sm"
          @click="showMore"
        >
          Show more
        </button>
      </template>
    </template>
  </BaseLayout>
</template>

<route lang="yaml">
name: activity-logs
meta:
  title: Activity Log
</route>