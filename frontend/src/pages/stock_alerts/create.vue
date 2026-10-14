<script setup>
import ConfirmDeleteModal from '@components/common/ConfirmDeleteModal.vue';
import StockAlertForm from '@components/stock_alerts/StockAlertForm.vue';
import StockAlertTable from '@components/stock_alerts/StockAlertTable.vue';
import BaseLayout from '@layouts/BaseLayout.vue';
import { useAuthStore } from '@stores/AuthStore.mjs';
import { useErrorStore } from '@stores/ErrorStore.mjs';
import { useProductStore } from '@stores/ProductStore.mjs';
import { useStockAlertStore } from '@stores/StockAlertStore.mjs';
import { onMounted, ref } from 'vue';

const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const errorStore = useErrorStore()
const stockalert = useStockAlertStore();
const showDeleteModal = ref(false);
const selectedStockAlert = ref(null);
async function add(data)
{
    try {
        await stockalert.stock_alertpost(data);
        errorStore.setSuccess('Stock alert successfully created!');
        setTimeout(() => {
            errorStore.clearSuccess(); 
        }, 6000);
    } catch (error) {
        console.error(error);
    }
}
async function deleteStockAler(stockAlert) {
  selectedStockAlert.value = stockAlert;
    showDeleteModal.value = true;
}
async function confirmDelete() {
    const message = await stockalert.stock_alertdelete(selectedStockAlert.value.id);

    errorStore.setSuccess(message);

    showDeleteModal.value = false;
    selectedStockAlert.value = null;
}
onMounted(async()=>{
  await errorStore.clearSuccess()
})
</script>
<template>
    <BaseLayout>
            <h1>New stockalert</h1>
            <StockAlertForm :products="useProductStore().products" :add="add" :errorStore/>
            <div v-if="stockalert.stock_alerts.length === 0" class="py-4 text-center text-slate-400">Loading</div>
            <div v-else>
            <div v-if="errorStore.successMessage" class="w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
              <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
            </div>
            <StockAlertTable :stockAlerts="stockalert.stock_alerts" :user1="canAdmin" :user2="canManage" :deleteStockAler="deleteStockAler"/>
            <ConfirmDeleteModal
            :show="showDeleteModal"
            title="Delete stock alert"
            :message="`Are you sure you want to delete ${selectedStockAlert?.name}?`"
            @confirm="confirmDelete"
            @cancel="showDeleteModal = false"/>
            </div>
    </BaseLayout>
</template>

<route lang="yaml">
name: stock_alerts.create
meta:
  title: StockAlert create
</route>