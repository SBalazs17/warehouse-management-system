<script setup>
import BaseLayout from '@layouts/BaseLayout.vue'
import StockMovementDetails from '@components/stock_movements/StockMovementDetails.vue'
import { ref, reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useStockMovementStore } from '@stores/StockMovementStore.mjs'

const movementStore = useStockMovementStore()
const movement = reactive({})
const route = useRoute()
const router = useRouter()
const isLoaded = ref(false)
const showSuccess = ref(route.query.updated === '1')

onMounted(async () => {
  Object.assign(movement, await movementStore.getStockMovement(route.params.id))
  isLoaded.value = true

  if (showSuccess.value) {
    router.replace({ query: {} })
    setTimeout(() => showSuccess.value = false, 3000)
  }
})
</script>

<template>
  <BaseLayout>
    <div class="container mx-auto px-4 py-6">
      <div v-if="showSuccess"
        class="max-w-6xl mx-auto mb-3 p-3 bg-green-50 border border-green-200 text-green-700 rounded text-sm">
        Stock movement successfully updated.
      </div>
      <div v-if="isLoaded" class="max-w-6xl mx-auto my-2">
        <StockMovementDetails :movement="movement" />
      </div>
      <div v-else class="text-slate-500 py-4">
        Loding...
      </div>
    </div>
  </BaseLayout>
</template>


<route lang="yaml">
name: stock_movements.show
meta:
  title: Stock movement show
</route>