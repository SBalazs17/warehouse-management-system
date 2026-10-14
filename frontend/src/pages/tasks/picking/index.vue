<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import BaseLayout from '@/layouts/BaseLayout.vue'
import { api, loadAll } from '@utils/http.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { sameId, missingItemsOf } from '@utils/stock.mjs'

const authStore = useAuthStore()

const readyOrders = ref([])
const blockedOrders = ref([])
const loading = ref(true)

const canPick = computed(() => authStore.user?.role !== 'warehouse_manager')
const hasWarehouse = computed(() => Boolean(authStore.user?.warehouse_id))

const statusLabels = {
  confirmed: 'Ready to pick',
  picking: 'In progress'
}

const statusColors = {
  confirmed: 'bg-blue-100 text-blue-700',
  picking: 'bg-amber-100 text-amber-700'
}

function isActive(order) {
  return order.status === 'confirmed' || order.status === 'picking'
}

function isMine(order) {
  const userId = order.user ? order.user.id : order.user_id

  return sameId(userId, authStore.user.id)
}

async function loadOrders() {
  loading.value = true

  if (!canPick.value || !hasWarehouse.value) {
    loading.value = false
    return
  }

  try {
    const inventories = await loadAll('inventories')
    const orders = await loadAll('orders', { user_id: authStore.user.id })

    for (const order of orders) {
      if (!isActive(order)) continue
      if (!isMine(order)) continue

      const response = await api.get('orders/' + order.id)
      const detail = response.data.data ?? response.data
      const missing = missingItemsOf(detail.items ?? [], inventories, authStore.user.warehouse_id)

      if (missing.length === 0) {
        readyOrders.value.push(detail)
      } else {
        detail.missingCount = missing.length
        blockedOrders.value.push(detail)
      }
    }
  } finally {
    loading.value = false
  }
}

onMounted(loadOrders)
</script>

<template>
  <BaseLayout>
    <div class="flex items-center gap-3">
      <RouterLink to="/tasks" class="text-sm text-gray-500 hover:text-gray-800">← Tasks</RouterLink>
    </div>

    <h1 class="mt-2 text-2xl font-bold text-gray-800">Picking</h1>
    <p class="mt-1 text-sm text-gray-500">Orders assigned to you.</p>

    <p v-if="loading" class="mt-6 text-gray-500">Loading...</p>

    <div v-else-if="!canPick" class="mt-6 rounded-md bg-gray-100 px-4 py-3 text-sm text-gray-600">
      A warehouse manager cannot collect orders. Assign them to a worker instead.
    </div>

    <div v-else-if="!hasWarehouse" class="mt-6 rounded-md bg-gray-100 px-4 py-3 text-sm text-gray-600">
      No warehouse assigned to your account. Picking needs a warehouse to work from.
    </div>

    <template v-else>
      <p v-if="readyOrders.length === 0" class="mt-6 text-gray-500">
        No orders to pick right now.
      </p>

      <div v-else class="mt-6 space-y-3">
        <RouterLink
          v-for="order in readyOrders"
          :key="order.id"
          :to="'/tasks/picking/' + order.id"
          class="flex items-center justify-between rounded-lg border border-gray-200 bg-white p-4 hover:border-gray-400"
        >
          <div>
            <p class="font-medium text-gray-800">Order #{{ order.id }}</p>
            <p class="text-sm text-gray-500">{{ order.partner?.name }}</p>
          </div>
          <span class="rounded-full px-2 py-0.5 text-xs font-medium" :class="statusColors[order.status]">
            {{ statusLabels[order.status] }}
          </span>
        </RouterLink>
      </div>

      <template v-if="blockedOrders.length > 0">
        <h2 class="mt-10 text-lg font-semibold text-gray-800">Waiting for stock</h2>
        <p class="mt-1 text-sm text-gray-500">
          {{ blockedOrders.length }} order(s) cannot be collected yet. These products have to arrive first.
        </p>

        <div class="mt-3 space-y-2">
          <RouterLink
            v-for="order in blockedOrders"
            :key="order.id"
            :to="'/tasks/picking/' + order.id"
            class="flex items-center justify-between rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm hover:border-amber-400"
          >
            <span class="font-medium text-gray-800">Order #{{ order.id }}</span>
            <span class="text-gray-600">{{ order.partner?.name }}</span>
            <span class="text-amber-700">{{ order.missingCount }} item(s) missing</span>
          </RouterLink>
        </div>
      </template>
    </template>
  </BaseLayout>
</template>

<route lang="yaml">
name: tasks.picking
meta:
  title: Picking
</route>