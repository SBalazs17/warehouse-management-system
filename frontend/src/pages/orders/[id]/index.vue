<script setup>
import BaseLayout from '@layouts/BaseLayout.vue';
import OrderDetails from '@components/orders/OrderDetails.vue';
import { ref, reactive, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { useRouter } from 'vue-router';
import { useOrderStore } from '@stores/OrderStore.mjs';

const orderStore = useOrderStore()
const order = reactive({})
const shippingDetails = reactive({})
const route = useRoute()
const router = useRouter()
const showSuccess = ref(route.query.updated === '1')

onMounted(async () => {
  Object.assign(order, await orderStore.getOrder(route.params.id))

  try {
    Object.assign(shippingDetails, await orderStore.getShippingDetails(route.params.id))
  } catch (error) {
  }
  if (showSuccess.value) {
    router.replace({ query: {} })
    setTimeout(() => showSuccess.value = false, 3000)
  }
})
</script>

<template>
  <BaseLayout>
    <div class="container mx-auto px-4 py-6">

      <div v-if="order.id" class="max-w-6xl mx-auto my-2">
        <div v-if="showSuccess" class="mb-3 p-3 bg-green-50 border border-green-200 text-green-700 rounded text-sm">
          Order successfully updated.
        </div>
        <OrderDetails :order="order" :shipping-details="shippingDetails" />

      </div>

      <div v-else class="text-slate-500 py-4">
        Loading...
      </div>

    </div>
  </BaseLayout>
</template>
<route lang="yaml">
name: orders.show
meta:
  title: Order details
  roles:
    - admin
    - warehouse_manager
    - manager
</route>