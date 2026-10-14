<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import BaseLayout from '@/layouts/BaseLayout.vue'
import { api } from '@utils/http.mjs'
import { useLocationStore } from '@stores/LocationStore.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'

const route = useRoute()
const locationStore = useLocationStore()
const authStore = useAuthStore()

const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)

const location = ref(null)
const inventories = ref([])
const loading = ref(true)

const locationId = Number(route.params.id)

const locationInventories = computed(() =>
  inventories.value.filter((inv) => (inv.location?.id ?? inv.location_id) === locationId)
)

async function loadData() {
  loading.value = true
  try {
    const [loc, invRes] = await Promise.all([
      locationStore.locationGet(locationId),
      api.get('inventories')
    ])
    location.value = loc
    inventories.value = invRes.data.data ?? invRes.data
  } finally {
    loading.value = false
  }
}

onMounted(loadData)
</script>

<template>
  <BaseLayout>
    <div class="flex items-center gap-3">
      <RouterLink to="/locations" class="text-sm text-slate-500 hover:text-slate-800">← Locations</RouterLink>
    </div>

    <p v-if="loading" class="mt-6 text-slate-500">Loading...</p>

    <template v-else-if="location">
      <div class="mt-2 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Location {{ location.code }}</h1>

        <RouterLink
          v-if="canManage"
          :to="`/locations/${location.id}/edit`"
          class="rounded-md bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900"
        >
          Edit
        </RouterLink>
      </div>

      <div class="mt-6 max-w-md rounded-lg border border-slate-200 bg-white p-6">
        <dl class="divide-y divide-slate-100">
          <div class="flex justify-between py-3">
            <dt class="text-sm text-slate-500">Code</dt>
            <dd class="text-sm font-medium text-slate-800">{{ location.code }}</dd>
          </div>
          <div class="flex justify-between py-3">
            <dt class="text-sm text-slate-500">Zone</dt>
            <dd class="text-sm font-medium text-slate-800">{{ location.zone }}</dd>
          </div>
          <div class="flex justify-between py-3">
            <dt class="text-sm text-slate-500">Warehouse</dt>
            <dd class="text-sm font-medium text-slate-800">{{ location.warehouse?.name ?? location.warehouse_id }}</dd>
          </div>
          <div class="flex justify-between py-3">
            <dt class="text-sm text-slate-500">Status</dt>
            <dd class="text-sm font-semibold" :class="location.is_occupied ? 'text-red-700' : 'text-green-700'">
              {{ location.is_occupied ? 'Reserved' : 'Free' }}
            </dd>
          </div>
        </dl>
      </div>

      <div class="mt-8">
        <h2 class="text-sm font-semibold uppercase text-slate-400">Products on this location</h2>

        <div class="mt-2 overflow-x-auto rounded-lg border border-slate-200">
          <table class="w-full min-w-max">
            <thead class="border-b border-slate-200">
              <tr>
                <th class="px-3 py-3 text-left text-sm font-semibold">PRODUCT</th>
                <th class="px-2 py-3 text-right text-sm font-semibold">QUANTITY</th>
                <th class="px-2 py-3 text-right text-sm font-semibold">RESERVED</th>
                <th class="px-3 py-3 text-right text-sm font-semibold">AVAILABLE</th>
              </tr>
            </thead>
            <tbody class="bg-white">
              <tr
                v-for="inv in locationInventories"
                :key="inv.id"
                class="border-b border-slate-200 last:border-b-0 hover:bg-slate-50"
              >
                <td class="px-3 py-2 text-sm text-slate-800">{{ inv.product?.name ?? ('#' + inv.product_id) }}</td>
                <td class="px-2 py-2 text-right text-sm text-slate-600">{{ inv.quantity }}</td>
                <td class="px-2 py-2 text-right text-sm text-slate-600">{{ inv.reserved_quantity }}</td>
                <td class="px-3 py-2 text-right text-sm font-semibold text-slate-800">
                  {{ inv.quantity - inv.reserved_quantity }}
                </td>
              </tr>
              <tr v-if="locationInventories.length === 0">
                <td colspan="4" class="py-4 text-center text-slate-400">No products on this location.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </template>
  </BaseLayout>
</template>
<route lang="yaml">
meta:
  title: Storage Bins
</route>