<script setup>
import { ref, computed, onMounted } from 'vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import { api, loadAll } from '@utils/http.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { sameId, findInventory, locationsOfProduct, searchProducts } from '@utils/stock.mjs'

const authStore = useAuthStore()

const warehouses = ref([])
const partners = ref([])
const locations = ref([])
const products = ref([])
const inventories = ref([])

const loading = ref(true)
const submitting = ref(false)
const errorMessage = ref('')
const successMessage = ref('')

const warehouseId = ref('')
const partnerId = ref('')
const search = ref('')
const newItem = ref({ product_id: '', location_id: '', quantity: 1 })

const items = ref([])
const putAwayLog = ref([])

const canPutAway = computed(() => {
  const role = authStore.user?.role

  return role === 'admin' || role === 'warehouse_manager' || role === 'manager'
})

const filteredProducts = computed(() => searchProducts(products.value, search.value))

const canAddItem = computed(() => {
  return warehouseId.value && newItem.value.product_id && newItem.value.location_id && newItem.value.quantity > 0
})

const canSubmit = computed(() => partnerId.value && items.value.length > 0)

const zones = computed(() => {
  const result = []

  for (const location of locations.value) {
    if (!sameId(location.warehouse_id, warehouseId.value)) continue

    const parts = location.code.split('-')
    const zoneName = parts[0]
    const shelfNumber = Number(parts[1])

    let zone = result.find((existing) => existing.name === zoneName)

    if (!zone) {
      zone = { name: zoneName, shelves: [] }
      result.push(zone)
    }

    let shelf = zone.shelves.find((existing) => existing.number === shelfNumber)

    if (!shelf) {
      shelf = { number: shelfNumber, bins: [] }
      zone.shelves.push(shelf)
    }

    shelf.bins.push(location)
  }

  result.sort((first, second) => first.name.localeCompare(second.name))

  for (const zone of result) {
    zone.shelves.sort((first, second) => second.number - first.number)

    for (const shelf of zone.shelves) {
      shelf.bins.sort((first, second) => slotOf(first) - slotOf(second))
    }
  }

  return result
})

function slotOf(location) {
  return Number(location.code.split('-')[2])
}

function columnsOf(zone) {
  let widest = 0

  for (const shelf of zone.shelves) {
    if (shelf.bins.length > widest) {
      widest = shelf.bins.length
    }
  }

  return widest
}

async function loadData() {
  loading.value = true

  try {
    warehouses.value = await loadAll('warehouses')
    locations.value = await loadAll('locations')
    products.value = await loadAll('products')
    inventories.value = await loadAll('inventories')

    const allPartners = await loadAll('partners')
    partners.value = allPartners.filter((partner) => partner.type === 'supplier')
  } finally {
    loading.value = false
  }
}

function productById(id) {
  return products.value.find((product) => sameId(product.id, id))
}

function locationById(id) {
  return locations.value.find((location) => sameId(location.id, id))
}

function warehouseName(id) {
  const warehouse = warehouses.value.find((item) => sameId(item.id, id))

  if (!warehouse) return ''

  return warehouse.name
}

function priceOf(productId) {
  const product = productById(productId)

  if (!product) return 0

  return Number(product.unit_price)
}

function stockOnBin(locationId) {
  let total = 0

  for (const inventory of inventories.value) {
    const inventoryLocationId = inventory.location ? inventory.location.id : inventory.location_id

    if (sameId(inventoryLocationId, locationId)) {
      total += inventory.quantity
    }
  }

  return total
}

function isSelected(location) {
  return sameId(newItem.value.location_id, location.id)
}

function binClass(location) {
  if (isSelected(location)) return 'border-sky-700 bg-sky-700 text-white'
  if (stockOnBin(location.id) > 0) return 'border-gray-300 bg-gray-100 text-gray-700 hover:border-sky-500'

  return 'border-gray-200 bg-white text-gray-500 hover:border-sky-500'
}

function binStockClass(location) {
  if (isSelected(location)) return 'text-sky-100'

  return 'text-gray-400'
}

function binStockText(location) {
  const stock = stockOnBin(location.id)

  if (stock > 0) return stock + ' pcs'

  return 'empty'
}

function selectedBinCode() {
  const location = locationById(newItem.value.location_id)

  if (!location) return 'none'

  return location.code
}

function onWarehouseChange() {
  newItem.value.location_id = ''
  items.value = []
}

function selectLocation(location) {
  if (isSelected(location)) {
    newItem.value.location_id = ''
  } else {
    newItem.value.location_id = location.id
  }
}

function existingInventory() {
  return findInventory(inventories.value, newItem.value.product_id, newItem.value.location_id)
}

function storedAt() {
  return locationsOfProduct(inventories.value, newItem.value.product_id)
}

function addItem() {
  const product = productById(newItem.value.product_id)
  const location = locationById(newItem.value.location_id)

  items.value.push({
    product_id: newItem.value.product_id,
    location_id: newItem.value.location_id,
    quantity: newItem.value.quantity,
    productName: product ? product.name : '',
    sku: product ? product.sku : '',
    locationCode: location ? location.code : '',
    failed: false,
    message: ''
  })

  newItem.value = { product_id: '', location_id: '', quantity: 1 }
  search.value = ''
  successMessage.value = ''
  errorMessage.value = ''
}

function removeItem(index) {
  items.value.splice(index, 1)
}

async function saveItem(item) {
  const existing = findInventory(inventories.value, item.product_id, item.location_id)

  if (existing) {
    await api.put('inventories/' + existing.id, {
      product_id: item.product_id,
      warehouse_id: warehouseId.value,
      location_id: item.location_id,
      quantity: existing.quantity + item.quantity,
      reserved_quantity: existing.reserved_quantity
    })
  } else {
    await api.post('inventories', {
      product_id: item.product_id,
      warehouse_id: warehouseId.value,
      location_id: item.location_id,
      quantity: item.quantity,
      reserved_quantity: 0
    })
  }
}

async function createMovement(savedItems) {
  const response = await api.post('stock-movements', {
    type: 'inbound',
    partner_id: partnerId.value,
    source_warehouse_id: null,
    target_warehouse_id: warehouseId.value,
    reference_number: 'INB-' + Date.now().toString().slice(-8),
    notes: 'Putaway into ' + warehouseName(warehouseId.value)
  })

  const movement = response.data.data ?? response.data

  for (const item of savedItems) {
    await api.post('stock-movement-items', {
      stock_movement_id: movement.id,
      product_id: item.product_id,
      quantity: item.quantity,
      unit_price: priceOf(item.product_id)
    })
  }

  return movement
}

async function submit() {
  errorMessage.value = ''
  successMessage.value = ''
  submitting.value = true

  const savedItems = []
  const failedItems = []

  for (const item of items.value) {
    try {
      await saveItem(item)
      savedItems.push(item)

      putAwayLog.value.unshift({
        product: item.productName,
        sku: item.sku,
        location: item.locationCode,
        warehouse: warehouseName(warehouseId.value),
        quantity: item.quantity,
        time: new Date().toLocaleTimeString()
      })
    } catch (error) {
      item.failed = true
      item.message = error.response?.data?.message ?? 'Failed to save.'
      failedItems.push(item)
    }
  }

  let reference = ''

  if (savedItems.length > 0) {
    try {
      const movement = await createMovement(savedItems)
      reference = movement.reference_number
    } catch {
      reference = ''
    }
  }

  await loadData()
  submitting.value = false

  items.value = failedItems

  if (failedItems.length > 0) {
    errorMessage.value = savedItems.length + ' item(s) saved, ' + failedItems.length + ' failed. Fix the red rows and try again.'
  } else if (reference) {
    successMessage.value = savedItems.length + ' item(s) put away. Movement: ' + reference
  } else {
    successMessage.value = savedItems.length + ' item(s) put away.'
  }
}

onMounted(loadData)
</script>

<template>
  <BaseLayout>
    <h1 class="text-2xl font-bold text-gray-800">Putaway</h1>
    <p class="mt-1 text-sm text-gray-500">Place received goods into storage bins.</p>

    <p v-if="loading" class="mt-6 text-gray-500">Loading...</p>

    <div v-else-if="!canPutAway" class="mt-6 rounded-md bg-gray-100 px-4 py-3 text-sm text-gray-600">
      Only a warehouse manager can put stock away.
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
            <label class="mb-1 block text-sm text-gray-600">Warehouse</label>
            <select
              v-model="warehouseId"
              class="w-full rounded-md border border-gray-300 p-2 text-sm"
              @change="onWarehouseChange"
            >
              <option value="">Select warehouse</option>
              <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">
                {{ warehouse.name }}
              </option>
            </select>
          </div>

          <div class="w-full sm:w-64">
            <label class="mb-1 block text-sm text-gray-600">Supplier</label>
            <select v-model="partnerId" class="w-full rounded-md border border-gray-300 p-2 text-sm">
              <option value="">Select supplier</option>
              <option v-for="partner in partners" :key="partner.id" :value="partner.id">
                {{ partner.name }}
              </option>
            </select>
          </div>
        </div>

        <template v-if="warehouseId">
          <p class="mt-6 text-sm font-semibold text-gray-700">Storage bins</p>
          <p class="mt-1 text-sm text-gray-500">Tap a bin to select it. Top shelf is shown first.</p>

          <div class="mt-3 space-y-5">
            <div v-for="zone in zones" :key="zone.name">
              <p class="mb-1.5 text-xs font-semibold uppercase tracking-wide text-gray-400">
                Zone {{ zone.name }}
              </p>

              <div class="space-y-1.5">
                <div
                  v-for="shelf in zone.shelves"
                  :key="shelf.number"
                  class="grid gap-1.5"
                  :style="{ gridTemplateColumns: 'repeat(' + columnsOf(zone) + ', minmax(0, 1fr))' }"
                >
                  <button
                    v-for="location in shelf.bins"
                    :key="location.id"
                    type="button"
                    class="rounded-md border px-2 py-2 text-center transition"
                    :class="binClass(location)"
                    @click="selectLocation(location)"
                  >
                    <span class="block text-sm font-semibold">{{ location.code }}</span>
                    <span class="block text-xs" :class="binStockClass(location)">
                      {{ binStockText(location) }}
                    </span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </template>

        <div class="mt-6 max-w-md">
          <label class="mb-1 block text-sm text-gray-600">Search product</label>
          <input
            v-model="search"
            type="text"
            placeholder="Name, SKU or barcode..."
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

          <div class="w-40">
            <label class="mb-1 block text-xs text-gray-500">Selected bin</label>
            <p
              class="rounded-md border border-gray-200 bg-gray-50 p-2 text-sm"
              :class="newItem.location_id ? 'font-semibold text-gray-800' : 'text-gray-400'"
            >
              {{ selectedBinCode() }}
            </p>
          </div>

          <div class="w-28">
            <label class="mb-1 block text-xs text-gray-500">Quantity</label>
            <input
              v-model.number="newItem.quantity"
              type="number"
              min="1"
              class="w-full rounded-md border border-gray-300 p-2 text-sm"
            />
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

        <p v-if="!warehouseId" class="mt-2 text-xs text-gray-400">Select a warehouse first.</p>

        <p v-if="newItem.product_id && storedAt().length > 0" class="mt-2 text-xs text-gray-500">
          Already stored at: {{ storedAt().join(' ') }}
        </p>

        <p
          v-if="newItem.product_id && newItem.location_id && existingInventory()"
          class="mt-2 rounded-md bg-blue-50 px-4 py-2 text-sm text-blue-800"
        >
          This bin already holds {{ existingInventory().quantity }} pcs of this product.
          The quantity will be increased.
        </p>

        <template v-if="items.length > 0">
          <p class="mt-8 text-sm font-semibold text-gray-700">Items to put away</p>

          <div class="mt-2 divide-y divide-gray-100 rounded-md border border-gray-200">
            <div
              v-for="(item, index) in items"
              :key="index"
              class="flex flex-wrap items-center justify-between gap-3 px-4 py-3"
              :class="item.failed ? 'bg-red-50' : ''"
            >
              <div>
                <p class="text-sm text-gray-800">{{ item.productName }}</p>
                <p class="text-xs text-gray-500">SKU: {{ item.sku }}</p>
                <p v-if="item.message" class="text-xs text-red-600">{{ item.message }}</p>
              </div>

              <div class="flex items-center gap-4">
                <span class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-sm font-semibold text-blue-800">
                  {{ item.locationCode }}
                </span>
                <span class="w-20 text-right text-sm text-gray-500">{{ item.quantity }} pcs</span>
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

          <button
            type="button"
            :disabled="submitting || !canSubmit"
            class="mt-6 rounded-md bg-sky-700 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900 disabled:opacity-60"
            @click="submit"
          >
            {{ submitting ? 'Saving...' : 'Put away ' + items.length + ' item(s)' }}
          </button>

          <p v-if="!partnerId" class="mt-2 text-xs text-gray-400">Select a supplier to record the movement.</p>
        </template>
      </div>

      <template v-if="putAwayLog.length > 0">
        <p class="mt-10 text-sm font-semibold text-gray-700">Put away in this session</p>

        <div class="mt-2 overflow-x-auto rounded-lg border border-gray-200 bg-white">
          <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
              <tr>
                <th class="px-4 py-2">Product</th>
                <th class="px-4 py-2">SKU</th>
                <th class="px-4 py-2">Warehouse</th>
                <th class="px-4 py-2">Bin</th>
                <th class="px-4 py-2 text-right">Quantity</th>
                <th class="px-4 py-2 text-right">Time</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="(entry, index) in putAwayLog" :key="index">
                <td class="px-4 py-2 text-gray-800">{{ entry.product }}</td>
                <td class="px-4 py-2 text-gray-500">{{ entry.sku }}</td>
                <td class="px-4 py-2 text-gray-600">{{ entry.warehouse }}</td>
                <td class="px-4 py-2">
                  <span class="rounded-md border border-blue-200 bg-blue-50 px-2 py-0.5 text-sm font-semibold text-blue-800">
                    {{ entry.location }}
                  </span>
                </td>
                <td class="px-4 py-2 text-right text-gray-600">{{ entry.quantity }} pcs</td>
                <td class="px-4 py-2 text-right text-gray-400">{{ entry.time }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </template>
    </template>
  </BaseLayout>
</template>

<route lang="yaml">
name: tasks.putaway
meta:
  title: Putaway
</route>