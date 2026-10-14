<script setup>
import StockAlertForm from '@components/stock_alerts/StockAlertForm.vue';
import StockAlertCard from '@components/stock_alerts/StockAlertCard.vue';
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs';
import { useErrorStore } from '@stores/ErrorStore.mjs'
import { useProductStore } from '@stores/ProductStore.mjs';
import { useStockAlertStore } from '@stores/StockAlertStore.mjs';
import { onMounted, reactive, ref } from 'vue';
import { useRoute } from 'vue-router';
import ConfirmDeleteModal from '@components/common/ConfirmDeleteModal.vue';

const errorStore = useErrorStore();
const route = useRoute();
const stockalerts = useStockAlertStore();
const product = reactive({});
const stockalert = reactive({});
const warehouse = reactive({});
const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const showDeleteModal = ref(false);
const selectedStockAlerId = ref(null);

onMounted(async() => {
  await errorStore.clearSuccess()
  Object.assign(stockalert, await useStockAlertStore().stock_alertget(route.params.id))
  Object.assign(product, stockalert.product)
  Object.assign(warehouse, stockalert.warehouse)
})
async function put(data)
{
   try {
      await stockalerts.stock_alertput(route.params.id, data);
      errorStore.setSuccess('Stock alert successfully updated!');
      setTimeout(() => {
            errorStore.clearSuccess(); 
        }, 6000);
      const updatedStockAler = await stockalerts.stock_alertget(route.params.id)
      Object.assign(stockalert, updatedStockAler)
   }catch (error) {
        console.error(error);
    }
}

async function deleteStockAler(id) {
  selectedStockAlerId.value = id;
    showDeleteModal.value = true;
}
async function confirmDelete() {
    const message = await stockalerts.stock_alertdelete(selectedStockAlerId.value);

    errorStore.setSuccess(message);

    showDeleteModal.value = false;
    selectedStockAlerId.value = null;
}
</script>
<template>
    <BaseLayout>
          <div v-if="stockalert.id" class="flex flex-col gap-1 my-2">
            <h1>Edit stockalert</h1>
            <StockAlertForm :products="useProductStore().products" :add="put" :errorStore/>
            <div v-if="errorStore.successMessage" class="mb-3 w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
              <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
            </div>
            <StockAlertCard :id="stockalert.id" :stockAlertId="stockalert.id" :message="stockalert.message" :is_resolved="stockalert.is_resolved" :name="stockalert.name" :product :warehouse :user1="canAdmin" :user2="canManage" :deleteStockAler="deleteStockAler"/>
              <ConfirmDeleteModal
            :show="showDeleteModal"
            title="Delete stock alert"
            :message="`Are you sure you want to delete ${stockalert.name}?`"
            @confirm="confirmDelete"
            @cancel="showDeleteModal = false"/>
        </div>
        <div v-else class="text-slate-500 py-4">
          Loading
        </div>
    </BaseLayout>
</template>

<route lang="yaml">
name: stock_alerts.edit
meta:
  title: StockAlert edit
</route>