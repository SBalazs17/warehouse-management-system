<script setup>
import { reactive, ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useStockMovementStore } from '@stores/StockMovementStore.mjs'
import StockMovementForm from '@components/stock_movements/StockMovementForm.vue'
import BaseLayout from '@layouts/BaseLayout.vue'

const route = useRoute()
const router = useRouter()
const movementStore = useStockMovementStore()
const movement = reactive({})
const isLoaded = ref(false)
const errorMessage = ref('')

onMounted(async () => {
  Object.assign(movement, await movementStore.getStockMovement(route.params.id))
  isLoaded.value = true
})

async function updateMovement(data) {
  errorMessage.value = ''
  try {
    await movementStore.updateStockMovement(route.params.id, data.movement)
    router.push({ name: 'stock_movements.show', params: { id: route.params.id }, query: { updated: '1' } })
  } catch (error) {
    errorMessage.value = error?.response?.data?.message ?? 'Hiba történt a mentés során.'
    console.error(error)
  }
}
</script>

<template>
  <BaseLayout>
    <div class="container mx-auto px-4 py-6">
      <div v-if="errorMessage"
        class="max-w-4xl mx-auto mb-3 p-3 bg-red-50 border border-red-200 text-red-700 rounded text-sm">
        {{ errorMessage }}
      </div>

      <div v-if="isLoaded" class="max-w-4xl mx-auto my-2">
        <StockMovementForm :movement="movement" @submit="updateMovement" />
      </div>
      <div v-else class="text-slate-500 py-4">
        Loading...
      </div>
    </div>
  </BaseLayout>
</template>

<route lang="yaml">
name: stock_movements.edit
meta:
  title: Stock movement edit
  roles:
    - admin
</route>