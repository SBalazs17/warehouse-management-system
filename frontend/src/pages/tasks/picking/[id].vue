<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter, RouterLink } from 'vue-router'
import BaseLayout from '@/layouts/BaseLayout.vue'
import { api, loadAll } from '@utils/http.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { sameId, warehouseIdOf, binsForItem, stockElsewhere } from '@utils/stock.mjs'

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()

const orderId = route.params.id

const order = ref(null)
const inventories = ref([])
const picks = ref({})
const loading = ref(true)
const working = ref(false)
const errorMessage = ref('')

const canPick = computed(() => authStore.user?.role !== 'warehouse_manager')
const warehouseId = computed(() => authStore.user?.warehouse_id)

const warehouseName = computed(() => {
  for (const inventory of inventories.value) {
    if (sameId(warehouseIdOf(inventory), warehouseId.value) && inventory.warehouse) {
      return inventory.warehouse.name
    }
  }

  return ''
})

const allCollected = computed(() => {
  if (!order.value || order.value.items.length === 0) return false

  for (const item of order.value.items) {
    if (remainingOf(item) > 0) return false
  }

  return true
})

const shortItems = computed(() => {
  const result = []

  if (!order.value) return result

  for (const item of order.value.items) {
    if (missingOf(item) > 0) {
      result.push(item)
    }
  }

  return result
})

async function loadData() {
  loading.value = true

  try {
    const response = await api.get('orders/' + orderId)
    order.value = response.data.data ?? response.data

    if (!order.value.items) {
      order.value.items = []
    }

    for (const item of order.value.items) {
      picks.value[item.id] = []
    }

    if (canPick.value && warehouseId.value) {
      inventories.value = await loadAll('inventories')
    }

    document.title = 'Order #' + orderId + ' | TechBay'
  } finally {
    loading.value = false
  }
}

function productName(item) {
  if (item.product) return item.product.name

  return '#' + item.product_id
}

function binsFor(item) {
  return binsForItem(item, inventories.value, warehouseId.value)
}

function picksFor(item) {
  return picks.value[item.id] ?? []
}

function collectedOf(item) {
  let total = 0

  for (const pick of picksFor(item)) {
    total += pick.quantity
  }

  return total
}

function remainingOf(item) {
  return item.quantity - collectedOf(item)
}

function takenFromBin(binId) {
  let total = 0

  for (const itemId in picks.value) {
    for (const pick of picks.value[itemId]) {
      if (sameId(pick.id, binId)) {
        total += pick.quantity
      }
    }
  }

  return total
}

function freeInBin(bin) {
  return Math.max(bin.available - takenFromBin(bin.id), 0)
}

function missingOf(item) {
  let free = 0

  for (const bin of binsFor(item)) {
    free += freeInBin(bin)
  }

  return Math.max(remainingOf(item) - free, 0)
}

function pickFromBin(item, bin) {
  return picksFor(item).find((pick) => sameId(pick.id, bin.id))
}

function toggleBin(item, bin) {
  const existing = pickFromBin(item, bin)

  if (existing) {
    picks.value[item.id] = picksFor(item).filter((pick) => pick !== existing)
    return
  }

  const quantity = Math.min(remainingOf(item), freeInBin(bin))

  if (quantity <= 0) return

  picks.value[item.id].push({ id: bin.id, code: bin.code, quantity: quantity })
}

function isBinDisabled(item, bin) {
  if (pickFromBin(item, bin)) return false

  return freeInBin(bin) === 0 || remainingOf(item) === 0
}

function rowClass(item) {
  if (missingOf(item) > 0) return 'bg-amber-50'
  if (remainingOf(item) === 0) return 'bg-green-50'

  return ''
}

function binClass(item, bin) {
  if (pickFromBin(item, bin)) {
    return 'border-green-300 bg-green-100 text-green-800 hover:bg-green-200'
  }

  return 'border-blue-200 bg-blue-50 text-blue-800 hover:bg-blue-100'
}

function shortageText() {
  const parts = []

  for (const item of shortItems.value) {
    const found = item.quantity - missingOf(item)
    parts.push(productName(item) + ' (' + found + '/' + item.quantity + ')')
  }

  return parts.join(', ')
}

async function sendStatus(body, fallbackMessage) {
  errorMessage.value = ''
  working.value = true

  try {
    await api.patch('orders/' + orderId + '/status', body)
    return true
  } catch (error) {
    errorMessage.value = error.response?.data?.message ?? fallbackMessage
    return false
  } finally {
    working.value = false
  }
}

async function startPicking() {
  const success = await sendStatus({ status: 'picking' }, 'Could not start picking.')

  if (success) {
    order.value.status = 'picking'
  }
}

async function finishPicking() {
  const success = await sendStatus({ status: 'done' }, 'Could not finish picking.')

  if (success) {
    router.push('/tasks/picking')
  }
}

async function reportShortage() {
  const body = {
    status: 'confirmed',
    notes: 'Shortage reported: ' + shortageText()
  }

  const success = await sendStatus(body, 'Could not report the shortage.')

  if (success) {
    router.push('/tasks/picking')
  }
}

onMounted(loadData)
</script>

<template>
  <BaseLayout>
    <RouterLink to="/tasks/picking" class="text-sm text-gray-500 hover:text-gray-800">← Picking</RouterLink>

    <p v-if="loading" class="mt-6 text-gray-500">Loading...</p>

    <div v-else-if="!canPick" class="mt-6 rounded-md bg-gray-100 px-4 py-3 text-sm text-gray-600">
      A warehouse manager cannot collect orders. Assign them to a worker instead.
    </div>

    <div v-else-if="!warehouseId" class="mt-6 rounded-md bg-gray-100 px-4 py-3 text-sm text-gray-600">
      No warehouse assigned to your account. Picking needs a warehouse to work from.
    </div>

    <template v-else-if="order">
      <h1 class="mt-2 text-2xl font-bold text-gray-800">Order #{{ order.id }}</h1>
      <p class="mt-1 text-sm text-gray-500">{{ order.partner?.name }}</p>

      <div v-if="errorMessage" class="mt-4 rounded-md bg-red-50 px-4 py-2 text-sm text-red-600">
        {{ errorMessage }}
      </div>

      <div v-if="order.status === 'confirmed'" class="mt-6">
        <button
          type="button"
          :disabled="working"
          class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900 disabled:opacity-60"
          @click="startPicking"
        >
          {{ working ? 'Starting...' : 'Start picking' }}
        </button>
      </div>

      <div v-else-if="order.status === 'picking'" class="mt-6">
        <p class="text-sm font-semibold text-gray-700">Items to collect</p>
        <p class="mt-1 text-sm text-gray-500">Tap a bin to take stock from it.</p>

        <p v-if="shortItems.length > 0" class="mt-2 rounded-md bg-amber-50 px-4 py-2 text-sm text-amber-800">
          {{ shortItems.length }} item(s) have less stock than needed. This order cannot be finished yet.
        </p>

        <div class="mt-2 divide-y divide-gray-100 rounded-md border border-gray-200">
          <div
            v-for="item in order.items"
            :key="item.id"
            class="flex items-start justify-between px-4 py-3"
            :class="rowClass(item)"
          >
            <div class="flex items-start gap-3">
              <span
                v-if="remainingOf(item) === 0"
                class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-green-600 text-xs font-bold text-white"
              >
                ✓
              </span>
              <span v-else class="mt-0.5 h-5 w-5 shrink-0 rounded-full border border-gray-300"></span>

              <div>
                <p class="text-sm text-gray-700">{{ productName(item) }}</p>

                <p v-if="missingOf(item) > 0" class="text-xs text-amber-700">
                  {{ missingOf(item) }} pcs missing in {{ warehouseName }}.
                </p>
                <p v-else-if="remainingOf(item) > 0" class="text-xs text-gray-500">
                  {{ collectedOf(item) }} / {{ item.quantity }} pcs collected.
                </p>
                <p v-else class="text-xs text-green-700">
                  <span v-for="(pick, index) in picksFor(item)" :key="pick.id">
                    <template v-if="index > 0"> + </template>{{ pick.quantity }} from {{ pick.code }}
                  </span>
                </p>

                <p v-if="missingOf(item) > 0 && stockElsewhere(item, inventories, warehouseId).length > 0" class="text-xs text-gray-500">
                  Elsewhere:
                  <span v-for="(row, index) in stockElsewhere(item, inventories, warehouseId)" :key="row.warehouse">
                    <template v-if="index > 0">, </template>{{ row.warehouse }} {{ row.quantity }} pcs
                  </span>
                </p>
              </div>
            </div>

            <div class="ml-6 flex items-start gap-4">
              <div class="flex max-w-md flex-wrap justify-end gap-1.5">
                <button
                  v-for="bin in binsFor(item)"
                  :key="bin.id"
                  type="button"
                  :disabled="isBinDisabled(item, bin)"
                  class="rounded-md border px-2.5 py-1 text-sm font-semibold disabled:opacity-40"
                  :class="binClass(item, bin)"
                  @click="toggleBin(item, bin)"
                >
                  <template v-if="pickFromBin(item, bin)">
                    {{ bin.code }} &minus;{{ pickFromBin(item, bin).quantity }}
                  </template>
                  <template v-else>
                    {{ bin.code }} ({{ freeInBin(bin) }} pcs)
                  </template>
                </button>

                <span v-if="binsFor(item).length === 0" class="text-sm text-gray-400">No stock</span>
              </div>

              <span class="w-20 text-right text-sm text-gray-500">{{ item.quantity }} pcs</span>
            </div>
          </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
          <button
            type="button"
            :disabled="working || !allCollected"
            class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-60"
            @click="finishPicking"
          >
            {{ working ? 'Finishing...' : 'Done' }}
          </button>

          <button
            v-if="shortItems.length > 0"
            type="button"
            :disabled="working"
            class="rounded-md border border-amber-300 px-4 py-2 text-sm font-medium text-amber-800 hover:bg-amber-50 disabled:opacity-60"
            @click="reportShortage"
          >
            {{ working ? 'Sending...' : 'Report shortage & send back' }}
          </button>
        </div>

        <p v-if="shortItems.length > 0" class="mt-2 text-xs text-amber-700">
          Not enough stock for every item. Report it and the manager will sort it out.
        </p>
        <p v-else-if="!allCollected" class="mt-2 text-xs text-gray-400">
          Collect every item to finish.
        </p>
      </div>
    </template>
  </BaseLayout>
</template>

<route lang="yaml">
meta:
  title: Picking
</route>