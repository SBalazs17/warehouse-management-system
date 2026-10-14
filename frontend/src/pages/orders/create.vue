<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useOrderStore } from '@stores/OrderStore.mjs'
import OrderForm from '@components/orders/OrderForm.vue'
import BaseLayout from '@layouts/BaseLayout.vue'

const router = useRouter()
const orderStore = useOrderStore()

const order = reactive({})
const shippingDetails = reactive({})
const errorMessage = ref('')
const isLoaded = ref(false)

async function createOrder(data) {
  errorMessage.value = ''
  try {
    const createdOrder = await orderStore.createOrder({
      ...data.order,
      items: data.items.map(item => ({
        product_id: item.product_id,
        quantity: item.quantity,
      })),
    })

    await orderStore.createShippingDetails(createdOrder.id, data.shipping)

    router.push({ name: 'orders.index' })
  } catch (error) {
    errorMessage.value = error?.response?.data?.message ?? 'Hiba történt a létrehozás során.'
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
      <div v-show="isLoaded" class="max-w-4xl mx-auto">
        <OrderForm :order :shipping-details="shippingDetails" @submit="createOrder" @ready="isLoaded = true" />
      </div>
      <div v-if="!isLoaded" class="text-slate-500 py-4">
        Loading...
      </div>
    </div>
  </BaseLayout>
</template>
<route lang="yaml">
name: orders.create
meta:
  title: Order create
  roles:
    - admin
    - manager
</route>