<script setup>
import { reactive, ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useOrderStore } from '@stores/OrderStore.mjs'
import OrderForm from '@components/orders/OrderForm.vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import { useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()
const orderStore = useOrderStore()

const order = reactive({})
const shippingDetails = reactive({})
const isLoaded = ref(false)
const errorMessage = ref('')

onMounted(async () => {
  Object.assign(order, await orderStore.getOrder(route.params.id))

  try {
    Object.assign(shippingDetails, await orderStore.getShippingDetails(route.params.id))
  } catch (error) {
  }

  isLoaded.value = true
})

async function updateOrder(data) {
  errorMessage.value = ''
  try {
    await orderStore.updateOrder(route.params.id, data.order)

    if (shippingDetails.id) {
      await orderStore.updateShippingDetails(route.params.id, data.shipping)
    } else {
      await orderStore.createShippingDetails(route.params.id, data.shipping)
    }

    router.push({
      name: 'orders.show', params: { id: route.params.id }, query: { updated: '1' }
    })
  } catch (error) {
    errorMessage.value = error?.response?.data?.message ?? 'An error occurred while saving.'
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
        <OrderForm :order :shipping-details="shippingDetails" :is-edit="true" @submit="updateOrder" />
      </div>
      <div v-else class="text-slate-500 py-4">
        Loading...
      </div>
    </div>
  </BaseLayout>
</template>
<route lang="yaml">
name: orders.edit
meta:
  title: Order edit
  roles:
    - admin
</route>
