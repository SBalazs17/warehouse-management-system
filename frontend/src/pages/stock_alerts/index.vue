<script setup>
import ConfirmDeleteModal from '@components/common/ConfirmDeleteModal.vue';
import StockAlertTable from '@components/stock_alerts/StockAlertTable.vue';
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs';
import { useErrorStore } from "@stores/ErrorStore.mjs";
import { useStockAlertStore } from '@stores/StockAlertStore.mjs';
import { onMounted, ref } from 'vue';

const errorStore = useErrorStore();
const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const stockAlerts = useStockAlertStore();
const showDeleteModal = ref(false);
const selectedStockAlert = ref(null);
async function deleteStockAler(stockAlert) {
  selectedStockAlert.value = stockAlert;
  showDeleteModal.value = true;
}
async function confirmDelete() {
  const message = await stockAlerts.stock_alertdelete(selectedStockAlert.value.id);

  errorStore.setSuccess(message);

  showDeleteModal.value = false;
  selectedStockAlert.value = null;
}
onMounted(async () => {
  await errorStore.clearSuccess()
    if (typeof stockAlerts.stock_alertsget === 'function') {
    await stockAlerts.stock_alertsget();
  }

})
</script>

<template>
  <BaseLayout>
      <div class="flex items-center justify-between">
        <h1>StockAlert</h1>
        <RouterLink v-if="canManage"
          class="rounded-md bg-sky-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
          to="/stock_alerts/create">Create StockAlert</RouterLink>
      </div>
      <div v-if="stockAlerts.stock_alerts.length === 0" class="py-4 text-center text-slate-400">Loading</div>
      <div v-else>
        <div v-if="errorStore.successMessage" class="w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
            <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
        </div>
        <StockAlertTable :stockAlerts="stockAlerts.stock_alerts" :user1="canAdmin" :deleteStockAler="deleteStockAler" :user2="canManage" />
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
name: stock_alerts.index
meta:
  title: StockAlert
</route>