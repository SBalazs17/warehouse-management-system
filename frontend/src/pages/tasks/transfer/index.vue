<script setup>
import { ref, computed, onMounted } from 'vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import { api, loadAll } from '@utils/http.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'
import {
  sameId,
  productIdOf,
  searchProducts,
  mainWarehouseOf,
  itemsToMove,
  canBeMoved
} from '@utils/stock.mjs'

const authStore = useAuthStore()

const warehouses = ref([])
const products = ref([])
const inventories = ref([])
const movements = ref([])
const locations = ref([])
const splitOrders = ref([])
const movingId = ref(null)

const loading = ref(true)
const submitting = ref(false)
const errorMessage = ref('')
const successMessage = ref('')

const sourceWarehouseId = ref('')
const targetWarehouseId = ref('')
const notes = ref('')

const search = ref('')
const newItem = ref({ product_id: '', quantity: 1 })
const items = ref([])

const canCreate = computed(() => {
  const role = authStore.user?.role

  return role === 'admin' || role === 'warehouse_manager'
})

const filteredProducts = computed(() => searchProducts(products.value, search.value))

const availableToAdd = computed(() => {
  if (!sourceWarehouseId.value || !newItem.value.product_id) return 0

  const free = freeStockIn(newItem.value.product_id, sourceWarehouseId.value)

  return free - alreadyAdded(newItem.value.product_id)
})

const tooMany = computed(() => {
  return newItem.value.product_id && sourceWarehouseId.value && newItem.value.quantity > availableToAdd.value
})

const canAddItem = computed(() => {
  if (!sourceWarehouseId.value) return false
  if (!newItem.value.product_id) return false
  if (newItem.value.quantity <= 0) return false
  if (tooMany.value) return false

  return true
})

const canSubmit = computed(() => {
  return (
    sourceWarehouseId.value &&
    targetWarehouseId.value &&
    sourceWarehouseId.value !== targetWarehouseId.value &&
    items.value.length > 0
  )
})

async function loadData() {
  loading.value = true

  if (!canCreate.value) {
    loading.value = false
    return
  }

  try {
    warehouses.value = await loadAll('warehouses')
    products.value = await loadAll('products')
    inventories.value = await loadAll('inventories')
    locations.value = await loadAll('locations')

    const allMovements = await loadAll('stock-movements')
    movements.value = allMovements.filter((movement) => movement.type === 'transfer')

    await loadSplitOrders()
  } finally {
    loading.value = false
  }
}

async function loadSplitOrders() {
  splitOrders.value = []

  const orders = await loadAll('orders')

  for (const order of orders) {
    if (order.status !== 'pending') continue

    const response = await api.get('orders/' + order.id)
    const detail = response.data.data ?? response.data
    const orderItems = detail.items ?? []

    const targetId = mainWarehouseOf(orderItems)

    if (!targetId) continue

    const toMove = itemsToMove(orderItems, targetId)

    if (toMove.length === 0) continue
    if (!canBeMoved(toMove)) continue

    splitOrders.value.push({
      id: order.id,
      partner: order.partner ? order.partner.name : '',
      targetId: targetId,
      targetName: warehouseNameById(targetId),
      items: toMove
    })
  }
}

function warehouseNameById(id) {
  const warehouse = warehouses.value.find((item) => sameId(item.id, id))

  if (!warehouse) return ''

  return warehouse.name
}

function productById(id) {
  return products.value.find((product) => sameId(product.id, id))
}

function priceOf(productId) {
  const product = productById(productId)

  if (!product) return 0

  return Number(product.unit_price)
}

function warehouseIdOfInventory(inventory) {
  if (inventory.warehouse) return inventory.warehouse.id

  return inventory.warehouse_id
}

function locationIdOfInventory(inventory) {
  if (inventory.location) return inventory.location.id

  return inventory.location_id
}

function freeOf(inventory) {
  return Math.max(inventory.quantity - inventory.reserved_quantity, 0)
}

function freeStockIn(productId, warehouseId) {
  let total = 0

  for (const inventory of inventories.value) {
    if (!sameId(productIdOf(inventory), productId)) continue
    if (!sameId(warehouseIdOfInventory(inventory), warehouseId)) continue

    total += freeOf(inventory)
  }

  return total
}

function alreadyAdded(productId) {
  let total = 0

  for (const item of items.value) {
    if (sameId(item.product_id, productId)) {
      total += item.quantity
    }
  }

  return total
}

function sourceRowsOf(productId, warehouseId) {
  const rows = []

  for (const inventory of inventories.value) {
    if (!sameId(productIdOf(inventory), productId)) continue
    if (!sameId(warehouseIdOfInventory(inventory), warehouseId)) continue
    if (freeOf(inventory) <= 0) continue

    rows.push(inventory)
  }

  rows.sort((first, second) => freeOf(second) - freeOf(first))

  return rows
}

function findTargetInventory(productId, warehouseId) {
  for (const inventory of inventories.value) {
    if (sameId(productIdOf(inventory), productId) && sameId(warehouseIdOfInventory(inventory), warehouseId)) {
      return inventory
    }
  }

  return null
}

function isBinEmpty(locationId) {
  for (const inventory of inventories.value) {
    if (sameId(locationIdOfInventory(inventory), locationId) && inventory.quantity > 0) {
      return false
    }
  }

  return true
}

function newLocationIn(warehouseId) {
  let firstLocationId = null

  for (const location of locations.value) {
    if (!sameId(location.warehouse_id, warehouseId)) continue

    if (isBinEmpty(location.id)) {
      return location.id
    }

    if (firstLocationId === null) {
      firstLocationId = location.id
    }
  }

  return firstLocationId
}

function hasPlaceIn(productId, warehouseId) {
  return findTargetInventory(productId, warehouseId) !== null || newLocationIn(warehouseId) !== null
}

async function saveInventory(inventory, productId) {
  await api.put('inventories/' + inventory.id, {
    product_id: productId,
    warehouse_id: warehouseIdOfInventory(inventory),
    location_id: locationIdOfInventory(inventory),
    quantity: inventory.quantity,
    reserved_quantity: inventory.reserved_quantity
  })
}

async function addToTarget(productId, warehouseId, quantity, reserved) {
  const target = findTargetInventory(productId, warehouseId)

  if (target) {
    target.quantity += quantity
    target.reserved_quantity += reserved
    await saveInventory(target, productId)

    return target
  }

  const response = await api.post('inventories', {
    product_id: productId,
    warehouse_id: warehouseId,
    location_id: newLocationIn(warehouseId),
    quantity: quantity,
    reserved_quantity: reserved
  })

  const created = response.data.data ?? response.data
  created.product_id = productId
  created.warehouse_id = warehouseId
  inventories.value.push(created)

  return created
}

async function transferItem(item) {
  const productId = item.product_id

  if (!hasPlaceIn(productId, targetWarehouseId.value)) {
    throw new Error('No bin available in the target warehouse.')
  }

  if (freeStockIn(productId, sourceWarehouseId.value) < item.quantity) {
    throw new Error('Not enough free stock at the source warehouse for ' + item.productName + '.')
  }

  let remaining = item.quantity

  for (const source of sourceRowsOf(productId, sourceWarehouseId.value)) {
    if (remaining <= 0) break

    const take = Math.min(remaining, freeOf(source))

    source.quantity -= take
    await saveInventory(source, productId)

    remaining -= take
  }

  await addToTarget(productId, targetWarehouseId.value, item.quantity, 0)
}

async function moveItem(item, targetId) {
  const productId = productIdOf(item)

  if (!hasPlaceIn(productId, targetId)) {
    throw new Error('No bin available in the target warehouse.')
  }

  const source = item.inventory
  const movedReserved = Math.min(item.quantity, source.reserved_quantity)

  source.quantity -= item.quantity
  source.reserved_quantity -= movedReserved
  await saveInventory(source, productId)

  return await addToTarget(productId, targetId, item.quantity, movedReserved)
}

function messageOf(error, fallbackMessage) {
  if (error.response) {
    return error.response.data?.message ?? fallbackMessage
  }

  return error.message || fallbackMessage
}

function generateReference() {
  return 'TRF-' + Date.now().toString().slice(-8)
}

async function moveOrder(order) {
  errorMessage.value = ''
  successMessage.value = ''
  movingId.value = order.id

  try {
    const response = await api.post('stock-movements', {
      type: 'transfer',
      partner_id: null,
      source_warehouse_id: order.items[0].inventory.warehouse.id,
      target_warehouse_id: order.targetId,
      reference_number: generateReference(),
      notes: 'Consolidating order #' + order.id
    })

    const movement = response.data.data ?? response.data

    for (const item of order.items) {
      const productId = productIdOf(item)

      await api.post('stock-movement-items', {
        stock_movement_id: movement.id,
        product_id: productId,
        quantity: item.quantity,
        unit_price: priceOf(productId)
      })

      const targetInventory = await moveItem(item, order.targetId)

      await api.put('order-items/' + item.id, {
        order_id: order.id,
        product_id: productId,
        inventory_id: targetInventory.id,
        quantity: item.quantity,
        unit_price: item.unit_price
      })
    }

    successMessage.value = 'Order #' + order.id + ' consolidated into ' + order.targetName + '.'
  } catch (error) {
    errorMessage.value = messageOf(error, 'Could not move the stock.')
  } finally {
    movingId.value = null
  }

  await loadData()
}

function onSourceChange() {
  items.value = []
}

function addItem() {
  const product = productById(newItem.value.product_id)

  items.value.push({
    product_id: newItem.value.product_id,
    quantity: newItem.value.quantity,
    unit_price: priceOf(newItem.value.product_id),
    productName: product ? product.name : '',
    sku: product ? product.sku : ''
  })

  newItem.value = { product_id: '', quantity: 1 }
  search.value = ''
  successMessage.value = ''
  errorMessage.value = ''
}

function removeItem(index) {
  items.value.splice(index, 1)
}

function resetForm() {
  sourceWarehouseId.value = ''
  targetWarehouseId.value = ''
  notes.value = ''
  items.value = []
}

async function submit() {
  errorMessage.value = ''
  successMessage.value = ''
  submitting.value = true

  try {
    const response = await api.post('stock-movements', {
      type: 'transfer',
      partner_id: null,
      source_warehouse_id: sourceWarehouseId.value,
      target_warehouse_id: targetWarehouseId.value,
      reference_number: generateReference(),
      notes: notes.value || null
    })

    const movement = response.data.data ?? response.data

    for (const item of items.value) {
      await api.post('stock-movement-items', {
        stock_movement_id: movement.id,
        product_id: item.product_id,
        quantity: item.quantity,
        unit_price: item.unit_price
      })

      await transferItem(item)
    }

    successMessage.value = 'Transfer completed: ' + movement.reference_number
    resetForm()
  } catch (error) {
    errorMessage.value = messageOf(error, 'Could not create the transfer.')
  } finally {
    submitting.value = false
  }

  await loadData()
}

onMounted(loadData)
</script>

<template>
  <BaseLayout>
    <h1 class="text-2xl font-bold text-gray-800">Warehouse transfer</h1>
    <p class="mt-1 text-sm text-gray-500">Move stock from one warehouse to another.</p>

    <p v-if="loading" class="mt-6 text-gray-500">Loading...</p>

    <div v-else-if="!canCreate" class="mt-6 rounded-md bg-gray-100 px-4 py-3 text-sm text-gray-600">
      Only a warehouse manager can create transfers.
    </div>

    <template v-else>
      <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4">
        <div v-if="errorMessage" class="mb-4 rounded-md bg-red-50 px-4 py-2 text-sm text-red-600">
          {{ errorMessage }}
        </div>
        <div v-if="successMessage" class="mb-4 rounded-md bg-green-50 px-4 py-2 text-sm text-green-700">
          {{ successMessage }}
        </div>

        <div class="flex flex-wrap gap-4">
          <div class="w-full sm:w-64">
            <label class="mb-1 block text-sm text-gray-600">From warehouse</label>
            <select
              v-model="sourceWarehouseId"
              class="w-full rounded-md border border-gray-300 p-2 text-sm"
              @change="onSourceChange"
            >
              <option value="">Select warehouse</option>
              <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">
                {{ warehouse.name }}
              </option>
            </select>
          </div>

          <div class="w-full sm:w-64">
            <label class="mb-1 block text-sm text-gray-600">To warehouse</label>
            <select v-model="targetWarehouseId" class="w-full rounded-md border border-gray-300 p-2 text-sm">
              <option value="">Select warehouse</option>
              <option
                v-for="warehouse in warehouses"
                :key="warehouse.id"
                :value="warehouse.id"
                :disabled="warehouse.id === sourceWarehouseId"
              >
                {{ warehouse.name }}
              </option>
            </select>
          </div>
        </div>

        <div class="mt-6 max-w-md">
          <label class="mb-1 block text-sm text-gray-600">Search product</label>
          <input
            v-model="search"
            type="text"
            placeholder="Name or SKU..."
            class="w-full rounded-md border border-gray-300 p-2 text-sm"
          />
        </div>

        <div class="mt-4 flex flex-wrap items-end gap-3">
          <div class="w-full sm:w-96">
            <label class="mb-1 block text-xs text-gray-500">Product</label>
            <select v-model="newItem.product_id" class="w-full rounded-md border border-gray-300 p-2 text-sm">
              <option value="">Select product ({{ filteredProducts.length }})</option>
              <option v-for="product in filteredProducts" :key="product.id" :value="product.id">
                {{ product.sku }} - {{ product.name }}
              </option>
            </select>
          </div>

          <div class="w-28">
            <label class="mb-1 block text-xs text-gray-500">Quantity</label>
            <input
              v-model.number="newItem.quantity"
              type="number"
              min="1"
              :max="availableToAdd"
              class="w-full rounded-md border p-2 text-sm"
              :class="tooMany ? 'border-red-400' : 'border-gray-300'"
            />
          </div>

          <div class="w-32">
            <label class="mb-1 block text-xs text-gray-500">Total</label>
            <p class="rounded-md border border-gray-200 bg-gray-50 p-2 text-sm text-gray-700">
              {{ (priceOf(newItem.product_id) * newItem.quantity).toFixed(2) }} €
            </p>
          </div>

          <button
            type="button"
            :disabled="!canAddItem"
            class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50"
            @click="addItem"
          >
            + Add item
          </button>
        </div>

        <p v-if="!sourceWarehouseId" class="mt-2 text-xs text-gray-400">Select the source warehouse first.</p>

        <p v-if="newItem.product_id" class="mt-2 text-xs text-gray-500">
          Unit price: {{ priceOf(newItem.product_id).toFixed(2) }} €
          <template v-if="sourceWarehouseId">
            &middot; free at source warehouse: {{ freeStockIn(newItem.product_id, sourceWarehouseId) }} pcs
          </template>
        </p>

        <p v-if="tooMany" class="mt-1 text-xs text-red-600">
          Only {{ Math.max(availableToAdd, 0) }} pcs can be added from the source warehouse.
        </p>

        <template v-if="items.length > 0">
          <p class="mt-8 text-sm font-semibold text-gray-700">Items to transfer</p>

          <div class="mt-2 divide-y divide-gray-100 rounded-md border border-gray-200">
            <div
              v-for="(item, index) in items"
              :key="index"
              class="flex flex-wrap items-center justify-between gap-3 px-4 py-3"
            >
              <div>
                <p class="text-sm text-gray-800">{{ item.productName }}</p>
                <p class="text-xs text-gray-500">SKU: {{ item.sku }}</p>
              </div>

              <div class="flex items-center gap-4">
                <span class="w-20 text-right text-sm text-gray-500">{{ item.quantity }} pcs</span>
                <span class="w-28 text-right text-sm font-medium text-gray-700">
                  {{ (item.unit_price * item.quantity).toFixed(2) }} €
                </span>
                <button
                  type="button"
                  class="rounded-md px-3 py-1 text-sm text-red-600 hover:bg-red-100"
                  @click="removeItem(index)"
                >
                  Remove
                </button>
              </div>
            </div>
          </div>
        </template>

        <div class="mt-6 max-w-md">
          <label class="mb-1 block text-sm text-gray-600">Notes</label>
          <textarea v-model="notes" rows="2" class="w-full rounded-md border border-gray-300 p-2 text-sm"></textarea>
        </div>

        <button
          type="button"
          :disabled="submitting || !canSubmit"
          class="mt-6 rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900 disabled:opacity-60"
          @click="submit"
        >
          {{ submitting ? 'Creating...' : 'Create transfer' }}
        </button>
      </div>

      <template v-if="splitOrders.length > 0">
        <p class="mt-10 text-sm font-semibold text-gray-700">Orders stored in several warehouses</p>
        <p class="mt-1 text-sm text-gray-500">
          Move the stock into one warehouse so the order can be assigned to a single worker.
        </p>

        <div class="mt-2 space-y-3">
          <div
            v-for="order in splitOrders"
            :key="order.id"
            class="rounded-lg border border-gray-200 bg-white p-4"
          >
            <div class="flex flex-wrap items-center justify-between gap-3">
              <div>
                <p class="font-medium text-gray-800">Order #{{ order.id }}</p>
                <p class="text-sm text-gray-500">{{ order.partner }}</p>
                <p class="text-xs text-gray-400">Target warehouse: {{ order.targetName }}</p>
              </div>

              <button
                type="button"
                :disabled="movingId === order.id"
                class="rounded-md bg-sky-700 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900 disabled:opacity-60"
                @click="moveOrder(order)"
              >
                {{ movingId === order.id ? 'Moving...' : 'Move stock' }}
              </button>
            </div>

            <div class="mt-3 divide-y divide-gray-100 border-t border-gray-100">
              <div
                v-for="item in order.items"
                :key="item.id"
                class="flex items-center justify-between py-2 text-sm"
              >
                <span class="text-gray-700">{{ item.product?.name }}</span>
                <span class="text-gray-500">
                  {{ item.inventory?.warehouse?.name }} {{ item.inventory?.location?.code }} &rarr;
                  {{ order.targetName }} &middot; {{ item.quantity }} pcs
                </span>
              </div>
            </div>
          </div>
        </div>
      </template>

      <p class="mt-10 text-sm font-semibold text-gray-700">Recent transfers</p>

      <div class="mt-2 overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-sm">
          <thead class="text-left uppercase tracking-wide">
            <tr>
              <th class="px-4 py-2">Reference</th>
              <th class="px-4 py-2">From</th>
              <th class="px-4 py-2">To</th>
              <th class="px-4 py-2 text-right">Created</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="movement in movements" :key="movement.id">
              <td class="px-4 py-2 font-medium text-gray-800">{{ movement.reference_number }}</td>
              <td class="px-4 py-2 text-gray-600">{{ movement.source_warehouse?.name ?? '-' }}</td>
              <td class="px-4 py-2 text-gray-600">{{ movement.target_warehouse?.name ?? '-' }}</td>
              <td class="px-4 py-2 text-right text-gray-400">{{ movement.created_at }}</td>
            </tr>
            <tr v-if="movements.length === 0">
              <td colspan="4" class="px-4 py-3 text-gray-400">No transfers yet.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </template>
  </BaseLayout>
</template>

<route lang="yaml">
name: tasks.transfer
meta:
  title: Transfer
</route>