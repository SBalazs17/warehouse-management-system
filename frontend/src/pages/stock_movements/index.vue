<script setup>
import BaseLayout from '@layouts/BaseLayout.vue'
import StatsCard from '@components/common/StatsCard.vue'
import StockMovementMobileCard from '@components/stock_movements/StockMovementMobileCard.vue'
import StockMovementTabletCard from '@components/stock_movements/StockMovementTabletCard.vue'
import StockMovementTable from '@components/stock_movements/StockMovementTable.vue'
import { onMounted, ref, computed } from 'vue'
import { useStockMovementStore } from '@stores/StockMovementStore.mjs'
import { usePartnerStore } from '@stores/PartnerStore.mjs'

const stockMovements = useStockMovementStore()
const partnerStore = usePartnerStore()
const search = ref('')
const typeFilter = ref('')
const sourceWarehouseFilter = ref('')
const targetWarehouseFilter = ref('')
const partnerFilter = ref('')
const sortField = ref('created_at')
const sortOrder = ref('desc')
const warehouses = ref([])
const isLoading = ref(true)

const totalMovements = computed(() => {
  return stockMovements.stockMovements.length
})

const totalInbound = computed(() => {
  return stockMovements.stockMovements.filter(
    movement => movement.type === 'inbound'
  ).length
})

const totalOutbound = computed(() => {
  return stockMovements.stockMovements.filter(
    movement => movement.type === 'outbound'
  ).length
})

const totalTransfers = computed(() => {
  return stockMovements.stockMovements.filter(
    movement => movement.type === 'transfer'
  ).length
})

async function applyFilter() {
  await stockMovements.getStockMovements({
    search: search.value,
    type: typeFilter.value,
    source_warehouse_id: sourceWarehouseFilter.value,
    target_warehouse_id: targetWarehouseFilter.value,
    partner_id: partnerFilter.value,
    sort_by: sortField.value,
    sort: sortOrder.value
  })
}

async function applySort(sort) {
  sortField.value = sort.sort_by
  sortOrder.value = sort.sort

  await stockMovements.getStockMovements({
    search: search.value,
    type: typeFilter.value,
    source_warehouse_id: sourceWarehouseFilter.value,
    target_warehouse_id: targetWarehouseFilter.value,
    partner_id: partnerFilter.value,
    sort_by: sortField.value,
    sort: sortOrder.value
  })
}

function loadWarehouses() {
  const map = new Map()

  stockMovements.stockMovements.forEach(movement => {
    const source = movement.source_warehouse
    const target = movement.target_warehouse

    if (source?.id) {
      map.set(source.id, source)
    }

    if (target?.id) {
      map.set(target.id, target)
    }
  })

  warehouses.value = Array.from(map.values()).sort((a, b) =>
    a.name.localeCompare(b.name)
  )
}

onMounted(async () => {
  await stockMovements.getStockMovements()

  loadWarehouses()

  await partnerStore.getPartners({ export: true })

  isLoading.value = false
})
</script>

<template>
  <BaseLayout>
    <div class="p-6 w-full overflow-hidden">

      <div class="flex justify-between items-center mb-6">
        <h1>
          Stock Movements
        </h1>
      </div>

      <div v-if="isLoading">Loading...</div>
      <template v-else>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
          <StatsCard title="Total movements" :value="totalMovements" description="all movements"
            color="text-slate-800" />

          <StatsCard title="Inbound" :value="totalInbound" description="incoming stock" color="text-green-800" />

          <StatsCard title="Outbound" :value="totalOutbound" description="outgoing stock" color="text-red-800" />

          <StatsCard title="Transfers" :value="totalTransfers" description="warehouse transfers"
            color="text-blue-800" />
        </div>

        <div class="flex items-center gap-3 mb-6 flex-wrap">
          <input v-model="search" type="text" placeholder="Search movements..."
            class="border border-slate-200 p-2 rounded-md flex-1 min-w-[220px]" @input="applyFilter" />

          <select v-model="typeFilter" class="border border-slate-200 p-2 rounded-md" @change="applyFilter">
            <option value="">All types</option>
            <option value="inbound">Inbound</option>
            <option value="outbound">Outbound</option>
            <option value="transfer">Transfer</option>
            <option value="return">Return</option>
          </select>

          <select v-model="sourceWarehouseFilter" class="border border-slate-200 p-2 rounded-md" @change="applyFilter">
            <option value="">All source warehouses</option>

            <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">
              {{ warehouse.name }}
            </option>
          </select>

          <select v-model="targetWarehouseFilter" class="border border-slate-200 p-2 rounded-md" @change="applyFilter">
            <option value="">All target warehouses</option>

            <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">
              {{ warehouse.name }}
            </option>
          </select>

          <select v-model="partnerFilter" class="border border-slate-200 p-2 rounded-md" @change="applyFilter">
            <option value="">All partners</option>

            <option v-for="partner of partnerStore.partners" :key="partner.id" :value="partner.id">
              {{ partner.name }}
            </option>
          </select>
        </div>

        <div class="md:hidden">
          <StockMovementMobileCard :stockMovements="stockMovements.stockMovements" @sort="applySort" />
        </div>
        <div class="hidden md:block lg:hidden">
          <StockMovementTabletCard :stockMovements="stockMovements.stockMovements" @sort="applySort" />
        </div>
        <div class="hidden lg:block">
          <StockMovementTable :stockMovements="stockMovements.stockMovements" @sort="applySort" />
        </div>
      </template>
    </div>
  </BaseLayout>
</template>

<route lang="yaml">
name: stock_movements.index
meta:
  title: Stock movements
</route>