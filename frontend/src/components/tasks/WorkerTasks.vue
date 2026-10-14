<script setup>
import { ref, onMounted } from 'vue'
import { api } from '@utils/http.mjs'

const movements = ref([])
const loading = ref(true)

const typeLabels = {
  inbound: 'Inbound',
  outbound: 'Picking',
  transfer: 'Transfer',
  return: 'Return'
}

const typeColors = {
  inbound: 'bg-green-100 text-green-700',
  outbound: 'bg-blue-100 text-blue-700',
  transfer: 'bg-amber-100 text-amber-700',
  return: 'bg-gray-100 text-gray-700'
}

async function loadMovements() {
  loading.value = true
  try {
    const response = await api.get('stock-movements')
    movements.value = response.data.data ?? response.data
  } finally {
    loading.value = false
  }
}

onMounted(loadMovements)
</script>

<template>
  <div>
    <h2 class="text-lg font-semibold text-gray-800">My Tasks</h2>
    <p class="mt-1 text-sm text-gray-500">Stock movements assigned to you.</p>

    <p v-if="loading" class="mt-6 text-gray-500">Loading...</p>

    <p v-else-if="movements.length === 0" class="mt-6 text-gray-500">
      You have no assigned tasks right now.
    </p>

    <div v-else class="mt-6 space-y-3">
      <div
        v-for="movement in movements"
        :key="movement.id"
        class="rounded-lg border border-gray-200 bg-white p-4"
      >
        <div class="flex items-center justify-between">
          <span class="font-medium text-gray-800">{{ movement.reference_number }}</span>
          <span class="rounded-full px-2 py-0.5 text-xs font-medium" :class="typeColors[movement.type]">
            {{ typeLabels[movement.type] ?? movement.type }}
          </span>
        </div>

        <p v-if="movement.notes" class="mt-2 text-sm text-gray-600">{{ movement.notes }}</p>

        <div v-if="movement.items && movement.items.length" class="mt-3 border-t border-gray-100 pt-3">
          <p class="text-xs font-semibold uppercase text-gray-400">Items</p>
          <ul class="mt-1 space-y-1">
            <li v-for="item in movement.items" :key="item.id" class="flex justify-between text-sm text-gray-600">
              <span>{{ item.product?.name ?? ('#' + item.product_id) }}</span>
              <span>{{ item.quantity }} pcs</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</template>