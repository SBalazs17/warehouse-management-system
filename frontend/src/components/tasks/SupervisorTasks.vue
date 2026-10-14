<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { api } from '@utils/http.mjs'

const orders = ref([])
const workers = ref([])
const movements = ref([])
const warehouses = ref([])
const loading = ref(true)

const orderStatuses = [
  { key: 'pending', label: 'Pending', color: '#9ca3af' },
  { key: 'confirmed', label: 'Ready to pick', color: '#3b82f6' },
  { key: 'picking', label: 'In progress', color: '#f59e0b' },
  { key: 'done', label: 'Done', color: '#22c55e' },
  { key: 'cancelled', label: 'Cancelled', color: '#ef4444' }
]

const movementTypes = [
  { key: 'inbound', label: 'Inbound', color: '#22c55e' },
  { key: 'outbound', label: 'Outbound', color: '#ef4444' },
  { key: 'transfer', label: 'Transfer', color: '#3b82f6' },
  { key: 'return', label: 'Return', color: '#f59e0b' }
]

const totalOrders = computed(() => orders.value.length)

const openOrders = computed(() =>
  orders.value.filter((order) => ['pending', 'confirmed', 'picking'].includes(order.status))
)

const unassigned = computed(() => orders.value.filter((order) => order.status === 'pending'))

async function loadData() {
  loading.value = true
  try {
    const [ordersRes, workersRes, movementsRes, warehousesRes] = await Promise.all([
      api.get('orders'),
      api.get('users', { params: { role: 'worker' } }),
      api.get('stock-movements'),
      api.get('warehouses')
    ])
    orders.value = ordersRes.data.data ?? ordersRes.data
    workers.value = (workersRes.data.data ?? workersRes.data).filter((user) => user.role === 'worker')
    movements.value = movementsRes.data.data ?? movementsRes.data
    warehouses.value = warehousesRes.data.data ?? warehousesRes.data
  } finally {
    loading.value = false
  }
}

function countByStatus(status) {
  return orders.value.filter((order) => order.status === status).length
}

function percentOfOrders(count) {
  if (totalOrders.value === 0) return 0
  return Math.round((count / totalOrders.value) * 100)
}

function countByType(type) {
  return movements.value.filter((movement) => movement.type === type).length
}

function percentOfMovements(count) {
  if (movements.value.length === 0) return 0
  return Math.round((count / movements.value.length) * 100)
}

function ordersOf(worker) {
  return orders.value.filter((order) => Number(order.user?.id ?? order.user_id) === Number(worker.id))
}

function activeOf(worker) {
  return ordersOf(worker).filter((order) => ['confirmed', 'picking'].includes(order.status))
}

function doneOf(worker) {
  return ordersOf(worker).filter((order) => order.status === 'done')
}

function loadPercent(worker) {
  const all = ordersOf(worker).length

  if (all === 0) return 0

  return Math.round((doneOf(worker).length / all) * 100)
}

function warehouseNameOf(worker) {
  const warehouse = warehouses.value.find((item) => Number(item.id) === Number(worker.warehouse_id))
  return warehouse ? warehouse.name : 'No warehouse'
}

onMounted(loadData)
</script>

<template>
  <div>
    <h2 class="text-lg font-semibold">Overview</h2>
    <p class="mt-1 text-sm">Orders, workload and stock movements at a glance.</p>

    <p v-if="loading" class="mt-6 text-sm">Loading...</p>

    <template v-else>
      <div class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="rounded-lg border p-4">
          <p class="text-xs uppercase tracking-wide">All orders</p>
          <p class="mt-1 text-2xl font-bold">{{ totalOrders }}</p>
        </div>
        <div class="rounded-lg border p-4">
          <p class="text-xs uppercase tracking-wide">Open</p>
          <p class="mt-1 text-2xl font-bold">{{ openOrders.length }}</p>
        </div>
        <div class="rounded-lg border p-4">
          <p class="text-xs uppercase tracking-wide">Waiting for assignment</p>
          <p class="mt-1 text-2xl font-bold">{{ unassigned.length }}</p>
        </div>
        <div class="rounded-lg border p-4">
          <p class="text-xs uppercase tracking-wide">Stock movements</p>
          <p class="mt-1 text-2xl font-bold">{{ movements.length }}</p>
        </div>
      </div>

      <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="rounded-lg border p-4">
          <p class="text-sm font-semibold">Orders by status</p>

          <div class="mt-3 space-y-3">
            <div v-for="status in orderStatuses" :key="status.key">
              <div class="flex justify-between text-xs">
                <span>{{ status.label }}</span>
                <span>{{ countByStatus(status.key) }} ({{ percentOfOrders(countByStatus(status.key)) }}%)</span>
              </div>
              <div class="mt-1 h-2 w-full rounded-full border">
                <div
                  class="h-full rounded-full"
                  :style="{ width: percentOfOrders(countByStatus(status.key)) + '%', backgroundColor: status.color }"
                ></div>
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-lg border p-4">
          <p class="text-sm font-semibold">Stock movements by type</p>

          <div class="mt-3 space-y-3">
            <div v-for="type in movementTypes" :key="type.key">
              <div class="flex justify-between text-xs">
                <span>{{ type.label }}</span>
                <span>{{ countByType(type.key) }} ({{ percentOfMovements(countByType(type.key)) }}%)</span>
              </div>
              <div class="mt-1 h-2 w-full rounded-full border">
                <div
                  class="h-full rounded-full"
                  :style="{ width: percentOfMovements(countByType(type.key)) + '%', backgroundColor: type.color }"
                ></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-6 rounded-lg border p-4">
        <p class="text-sm font-semibold">Workload</p>

        <div class="mt-3 space-y-4">
          <div v-for="worker in workers" :key="worker.id">
            <div class="flex flex-wrap justify-between gap-2 text-sm">
              <span>{{ worker.name }}</span>
              <span class="text-xs">{{ warehouseNameOf(worker) }}</span>
            </div>

            <div class="mt-1 flex justify-between text-xs">
              <span>{{ activeOf(worker).length }} active, {{ doneOf(worker).length }} done</span>
              <span>{{ ordersOf(worker).length }} total</span>
            </div>

            <div class="mt-1 h-2 w-full rounded-full border">
              <div
                class="h-full rounded-full"
                :style="{ width: loadPercent(worker) + '%', backgroundColor: '#22c55e' }"
              ></div>
            </div>
          </div>

          <p v-if="workers.length === 0" class="text-sm">No workers yet.</p>
        </div>
      </div>

      <h2 class="mt-10 text-lg font-semibold">Orders</h2>

      <div class="mt-2 overflow-x-auto rounded-lg border">
        <table class="w-full text-sm">
          <thead>
            <tr class="text-left text-xs uppercase tracking-wide">
              <th class="px-4 py-3">Order no</th>
              <th class="px-4 py-3">Partner</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-4 py-3">Worker</th>
              <th class="px-4 py-3">Expected</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="order in openOrders" :key="order.id" class="border-t">
              <td class="px-4 py-3 font-medium">
                <RouterLink :to="`/tasks/picking/${order.id}`">ORD-{{ order.id }}</RouterLink>
              </td>
              <td class="px-4 py-3">{{ order.partner?.name ?? '' }}</td>
              <td class="px-4 py-3">{{ order.status }}</td>
              <td class="px-4 py-3">{{ order.user?.name ?? 'Unassigned' }}</td>
              <td class="px-4 py-3">{{ order.expected_date ?? '' }}</td>
            </tr>
            <tr v-if="openOrders.length === 0" class="border-t">
              <td colspan="5" class="px-4 py-3">No open orders.</td>
            </tr>
          </tbody>
        </table>
      </div>

    </template>
  </div>
</template>