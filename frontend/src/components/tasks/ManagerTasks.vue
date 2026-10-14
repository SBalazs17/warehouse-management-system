<script setup>
import { ref, computed, onMounted } from 'vue'
import { api, loadAll } from '@utils/http.mjs'
import { sameId } from '@utils/stock.mjs'

const SHORTAGE_PREFIX = 'Shortage reported:'

const pendingOrders = ref([])
const activeOrders = ref([])
const workers = ref([])
const orderWarehouses = ref({})
const selectedWorker = ref({})

const loading = ref(true)
const busyId = ref(null)
const errorMessage = ref('')

const showConfirmed = ref(true)
const showPicking = ref(true)

const statusLabels = {
  confirmed: 'Confirmed',
  picking: 'In progress'
}

const statusColors = {
  confirmed: 'bg-blue-100 text-blue-700',
  picking: 'bg-amber-100 text-amber-700'
}

const reportedOrders = computed(() => {
  const result = []

  for (const order of activeOrders.value) {
    if (isReported(order)) {
      result.push(order)
    }
  }

  return result
})

const visibleOrders = computed(() => {
  const result = []

  for (const order of activeOrders.value) {
    if (isReported(order)) continue
    if (order.status === 'confirmed' && !showConfirmed.value) continue
    if (order.status === 'picking' && !showPicking.value) continue

    result.push(order)
  }

  result.sort(compareOrders)

  return result
})

function isReported(order) {
  return (order.notes ?? '').startsWith(SHORTAGE_PREFIX)
}

function shortageTextOf(order) {
  return order.notes.replace(SHORTAGE_PREFIX, '').trim()
}

function compareOrders(first, second) {
  if (first.status === 'confirmed' && second.status !== 'confirmed') return -1
  if (first.status !== 'confirmed' && second.status === 'confirmed') return 1

  return second.id - first.id
}

function warehousesOfItems(items) {
  const names = []
  let lastId = null

  for (const item of items) {
    const warehouse = item.inventory ? item.inventory.warehouse : null

    if (!warehouse) continue

    if (!names.includes(warehouse.name)) {
      names.push(warehouse.name)
      lastId = warehouse.id
    }
  }

  let singleId = null

  if (names.length === 1) {
    singleId = lastId
  }

  return { id: singleId, names: names }
}

async function refresh() {
  const orders = await loadAll('orders')
  workers.value = await loadAll('users', { role: 'worker' })

  pendingOrders.value = []
  activeOrders.value = []

  for (const order of orders) {
    if (order.status === 'pending') {
      pendingOrders.value.push(order)
    }

    if (order.status === 'confirmed' || order.status === 'picking') {
      activeOrders.value.push(order)
    }
  }

  for (const order of pendingOrders.value) {
    try {
      const response = await api.get('orders/' + order.id)
      const detail = response.data.data ?? response.data

      orderWarehouses.value[order.id] = warehousesOfItems(detail.items ?? [])
    } catch {
      orderWarehouses.value[order.id] = { id: null, names: [] }
    }
  }
}

function warehouseNamesOf(order) {
  const info = orderWarehouses.value[order.id]

  if (!info) return ''

  return info.names.join(', ')
}

function workersFor(order) {
  const info = orderWarehouses.value[order.id]

  if (!info || !info.id) return []

  return workers.value.filter((worker) => sameId(worker.warehouse_id, info.id))
}

function optionsFor(order) {
  if (order.status === 'confirmed') {
    return [{ value: 'cancelled', label: 'Cancel' }]
  }

  return [
    { value: 'confirmed', label: 'Send back' },
    { value: 'cancelled', label: 'Cancel' }
  ]
}

function optionClass(option) {
  if (option.value === 'cancelled') {
    return 'border-red-200 text-red-700 hover:bg-red-50'
  }

  return 'border-gray-300 text-gray-700 hover:bg-gray-50'
}

function showError(order, error, fallbackMessage) {
  const message = error.response?.data?.message ?? fallbackMessage

  errorMessage.value = 'Order #' + order.id + ': ' + message
}

async function assign(order) {
  errorMessage.value = ''

  const workerId = selectedWorker.value[order.id]

  if (!workerId) {
    errorMessage.value = 'Please select a worker first.'
    return
  }

  busyId.value = order.id

  try {
    await api.put('orders/' + order.id, { user_id: workerId, status: 'confirmed' })
    await refresh()
  } catch (error) {
    showError(order, error, 'Assignment failed.')
  } finally {
    busyId.value = null
  }
}

async function changeStatus(order, status) {
  errorMessage.value = ''
  busyId.value = order.id

  try {
    await api.patch('orders/' + order.id + '/status', { status: status })
    await refresh()
  } catch (error) {
    showError(order, error, 'Status change failed.')
  } finally {
    busyId.value = null
  }
}

async function clearShortage(order) {
  errorMessage.value = ''
  busyId.value = order.id

  try {
    await api.put('orders/' + order.id, { notes: null })
    await refresh()
  } catch (error) {
    showError(order, error, 'Could not clear the note.')
  } finally {
    busyId.value = null
  }
}

onMounted(async () => {
  try {
    await refresh()
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div>
    <div v-if="errorMessage" class="mb-4 rounded-md bg-red-50 px-4 py-2 text-sm text-red-600">
      {{ errorMessage }}
    </div>

    <p v-if="loading" class="text-gray-500">Loading...</p>

    <template v-else>
      <section v-if="reportedOrders.length > 0" class="mb-8">
        <h2 class="text-lg font-semibold text-gray-800">Reported shortages</h2>
        <p class="mt-1 text-sm text-gray-500">
          Workers sent these orders back because the stock was not enough.
        </p>

        <div class="mt-3 space-y-2">
          <div
            v-for="order in reportedOrders"
            :key="order.id"
            class="rounded-lg border border-amber-200 bg-amber-50 p-3"
          >
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex flex-wrap items-center gap-2">
                <p class="font-medium text-gray-800">Order #{{ order.id }}</p>
                <span class="rounded-full px-2 py-0.5 text-xs font-medium" :class="statusColors[order.status]">
                  {{ statusLabels[order.status] }}
                </span>
                <span class="text-sm text-gray-500">{{ order.partner?.name }}</span>
                <span class="text-xs text-gray-400">{{ order.user?.name ?? 'nobody' }}</span>
              </div>

              <div class="flex shrink-0 gap-1.5">
                <button
                  type="button"
                  :disabled="busyId === order.id"
                  class="rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-60"
                  @click="clearShortage(order)"
                >
                  Mark as handled
                </button>
                <button
                  type="button"
                  :disabled="busyId === order.id"
                  class="rounded-md border border-red-200 bg-white px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-50 disabled:opacity-60"
                  @click="changeStatus(order, 'cancelled')"
                >
                  Cancel
                </button>
              </div>
            </div>

            <p class="mt-1.5 text-sm text-amber-800">{{ shortageTextOf(order) }}</p>
          </div>
        </div>
      </section>

      <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <section>
          <h2 class="text-lg font-semibold text-gray-800">Assign orders</h2>
          <p class="mt-1 text-sm text-gray-500">
            Assign incoming orders to a worker in the same warehouse.
          </p>

          <p v-if="pendingOrders.length === 0" class="mt-4 text-sm text-gray-500">
            No orders waiting to be assigned.
          </p>

          <div v-else class="mt-4 space-y-2">
            <div
              v-for="order in pendingOrders"
              :key="order.id"
              class="rounded-lg border border-gray-200 bg-white p-3"
            >
              <div class="flex items-baseline justify-between gap-2">
                <p class="font-medium text-gray-800">Order #{{ order.id }}</p>
                <p class="truncate text-sm text-gray-500">{{ order.partner?.name }}</p>
              </div>

              <p v-if="warehouseNamesOf(order)" class="mt-0.5 text-xs text-gray-400">
                Stock in: {{ warehouseNamesOf(order) }}
              </p>

              <div class="mt-2 flex items-center gap-2">
                <select
                  v-model="selectedWorker[order.id]"
                  :disabled="workersFor(order).length === 0"
                  class="min-w-0 flex-1 rounded-md border border-gray-300 px-2 py-1.5 text-sm disabled:bg-gray-50"
                >
                  <option value="" disabled>Select worker...</option>
                  <option v-for="worker in workersFor(order)" :key="worker.id" :value="worker.id">
                    {{ worker.name }}
                  </option>
                </select>

                <button
                  type="button"
                  :disabled="busyId === order.id || workersFor(order).length === 0"
                  class="shrink-0 rounded-md bg-gray-800 px-3 py-1.5 text-sm font-medium text-white hover:bg-gray-900 disabled:opacity-60"
                  @click="assign(order)"
                >
                  {{ busyId === order.id ? '...' : 'Assign' }}
                </button>
              </div>
            </div>
          </div>
        </section>

        <section>
          <h2 class="text-lg font-semibold text-gray-800">Orders in progress</h2>
          <p class="mt-1 text-sm text-gray-500">Assigned orders and their current status.</p>

          <div class="mt-3 flex flex-wrap items-center gap-4">
            <label class="flex items-center gap-2 text-sm text-gray-600">
              <input v-model="showConfirmed" type="checkbox" class="h-4 w-4" />
              Confirmed
            </label>
            <label class="flex items-center gap-2 text-sm text-gray-600">
              <input v-model="showPicking" type="checkbox" class="h-4 w-4" />
              In progress
            </label>
            <span class="text-sm text-gray-400">{{ visibleOrders.length }}</span>
          </div>

          <p v-if="visibleOrders.length === 0" class="mt-4 text-sm text-gray-500">
            Nothing matches the selected filters.
          </p>

          <div v-else class="mt-4 space-y-2">
            <div
              v-for="order in visibleOrders"
              :key="order.id"
              class="rounded-lg border border-gray-200 bg-white p-3"
            >
              <div class="flex items-center justify-between gap-2">
                <div class="flex min-w-0 items-center gap-2">
                  <p class="font-medium text-gray-800">Order #{{ order.id }}</p>
                  <span class="shrink-0 rounded-full px-2 py-0.5 text-xs font-medium" :class="statusColors[order.status]">
                    {{ statusLabels[order.status] }}
                  </span>
                </div>
                <p class="truncate text-sm text-gray-500">{{ order.partner?.name }}</p>
              </div>

              <div class="mt-2 flex items-center justify-between gap-2">
                <p class="truncate text-xs text-gray-400">{{ order.user?.name ?? 'nobody' }}</p>

                <div class="flex shrink-0 gap-1.5">
                  <button
                    v-for="option in optionsFor(order)"
                    :key="option.value"
                    type="button"
                    :disabled="busyId === order.id"
                    class="rounded-md border px-2.5 py-1 text-xs font-medium disabled:opacity-60"
                    :class="optionClass(option)"
                    @click="changeStatus(order, option.value)"
                  >
                    {{ option.label }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </template>
  </div>
</template>