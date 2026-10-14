<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import BaseLayout from '@/layouts/BaseLayout.vue'
import { api } from '@utils/http.mjs'
import { useLocationStore } from '@stores/LocationStore.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'

const locationStore = useLocationStore()
const authStore = useAuthStore()

const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)

const sortField = ref('code')
const sortOrder = ref('asc')

function sortBy(field) {
  if (sortField.value === field) {
    sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortField.value = field
    sortOrder.value = 'asc'
  }
}

const sortedLocations = computed(() => {
  const list = [...locationStore.locations]
  list.sort((a, b) => {
    let valA = a[sortField.value]
    let valB = b[sortField.value]
    if (sortField.value === 'warehouse_id') {
      valA = a.warehouse?.name ?? ''
      valB = b.warehouse?.name ?? ''
    }
    if (valA < valB) return sortOrder.value === 'asc' ? -1 : 1
    if (valA > valB) return sortOrder.value === 'asc' ? 1 : -1
    return 0
  })
  return list
})

const capacities = ref([])
const capacityLoading = ref(true)

function zoneColor(percent) {
  if (percent < 50) return 'bg-green-500'
  if (percent <= 85) return 'bg-amber-500'
  return 'bg-red-500'
}

async function loadCapacities() {
  capacityLoading.value = true
  try {
    const warehousesRes = await api.get('warehouses')
    const warehouses = warehousesRes.data.data ?? warehousesRes.data
    const results = []
    for (const wh of warehouses) {
      const capRes = await api.get(`warehouses/${wh.id}/capacity`)
      results.push({ warehouse: wh, zones: capRes.data.zones ?? [] })
    }
    capacities.value = results
  } finally {
    capacityLoading.value = false
  }
}

async function remove(id) {
  if (confirm('Are you sure you want to delete this location?')) {
    await locationStore.locationDelete(id)
    loadCapacities()
  }
}

onMounted(() => {
  locationStore.locationsGet()
  loadCapacities()
})
</script>

<template>
  <BaseLayout>
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold text-slate-800">Storage Bins</h1>

      <RouterLink
        v-if="canManage"
        to="/locations/create"
        class="rounded-md bg-sky-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
      >
        + New location
      </RouterLink>
    </div>

    <div class="mt-6">
      <h2 class="text-sm font-semibold uppercase text-slate-400">Capacity</h2>
      <p v-if="capacityLoading" class="mt-2 text-sm text-slate-500">Loading capacity...</p>
      <div v-else class="mt-2 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div v-for="cap in capacities" :key="cap.warehouse.id" class="rounded-lg border border-slate-200 bg-white p-4">
          <p class="font-medium text-sky-700">{{ cap.warehouse.name }}</p>
          <div class="mt-3 space-y-2">
            <div v-for="zone in cap.zones" :key="zone.zone">
              <div class="flex justify-between text-xs text-slate-500">
                <span>Zone {{ zone.zone }}</span>
                <span>{{ zone.occupied }}/{{ zone.total }} ({{ zone.percent }}%)</span>
              </div>
              <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                <div class="h-2 rounded-full" :class="zoneColor(zone.percent)" :style="{ width: zone.percent + '%' }"></div>
              </div>
            </div>
            <p v-if="cap.zones.length === 0" class="text-xs text-slate-400">No zones.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-8 overflow-x-auto rounded-lg border border-slate-200">
      <table class="w-full min-w-max">
        <thead>
          <tr class="border-b border-slate-200 bg-sky-700">
            <th @click="sortBy('code')" class="px-3 py-3 text-left text-sm font-semibold">
              CODE <span v-if="sortField === 'code'">{{ sortOrder === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th @click="sortBy('zone')" class="px-2 py-3 text-left text-sm font-semibold">
              ZONE <span v-if="sortField === 'zone'">{{ sortOrder === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th @click="sortBy('warehouse_id')" class="px-2 py-3 text-left text-sm font-semibold">
              WAREHOUSE <span v-if="sortField === 'warehouse_id'">{{ sortOrder === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th @click="sortBy('is_occupied')" class="px-2 py-3 text-center text-sm font-semibold">
              RESERVED <span v-if="sortField === 'is_occupied'">{{ sortOrder === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th class="px-3 py-3 text-center text-sm font-semibold">ACTIONS</th>
          </tr>
        </thead>

        <tbody class="bg-white">
          <tr
            v-for="location in sortedLocations"
            :key="location.id"
            class="border-b border-slate-200 last:border-b-0 hover:bg-slate-50"
          >
            <td class="px-3 py-2 text-sm font-medium text-slate-800">{{ location.code }}</td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ location.zone }}</td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ location.warehouse?.name ?? location.warehouse_id }}</td>
            <td class="px-2 py-2 text-center">
              <span class="px-2 py-1 text-sm font-semibold" :class="location.is_occupied ? 'text-red-700' : 'text-green-700'">
                {{ location.is_occupied ? 'Reserved' : 'Free' }}
              </span>
            </td>
            <td class="px-3 py-2">
              <div class="flex justify-center gap-2">
                <RouterLink
                  :to="`/locations/${location.id}`"
                  class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-sky-600"
                  title="View"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </RouterLink>

                <RouterLink
                  v-if="canManage"
                  :to="`/locations/${location.id}/edit`"
                  class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-amber-600"
                  title="Edit"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </RouterLink>

                <button
                  v-if="canManage"
                  type="button"
                  class="rounded p-2 text-slate-400 transition-colors hover:bg-slate-100 hover:text-red-600"
                  title="Delete"
                  @click="remove(location.id)"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="sortedLocations.length === 0">
            <td colspan="5" class="py-4 text-center text-slate-400">No locations yet.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </BaseLayout>
</template>
<route lang="yaml">
meta:
  title: Storage Bins
</route>