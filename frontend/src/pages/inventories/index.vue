<script setup>
import ConfirmDeleteModal from '@components/common/ConfirmDeleteModal.vue';
import InventoryCard from '@components/inventories/InventoryCard.vue';
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs';
import { useErrorStore } from "@stores/ErrorStore.mjs";
import { useInventoryStore } from '@stores/InventoryStore.mjs';
import { onMounted, ref } from 'vue';

const errorStore = useErrorStore();
const authStore = useAuthStore()
const inventoryStore = useInventoryStore();
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const showDeleteModal = ref(false);
const selectedInvetory = ref(null);

onMounted(async () => {
    await errorStore.clearSuccess()
    if(errorStore) errorStore.message = null;
    await inventoryStore.inventoriesget();
})

async function deleteInvetory(inventory) {
  selectedInvetory.value = inventory;
  showDeleteModal.value = true;
}

async function confirmDelete() {
    try {
        errorStore.message = null; 
        const message = await inventoryStore.inventorydelete(selectedInvetory.value.id);
        errorStore.setSuccess(message);
        await inventoryStore.inventoriesget(); 

    } catch (error) {
        const apiError = error.response?.data?.message || 'An error occurred during the deletion.';
        errorStore.message = apiError; 
    } finally {
        showDeleteModal.value = false;
        selectedInvetory.value = null;
    }
}
</script>

<template>
   <BaseLayout>
      <div class="flex items-center justify-between">
        <h1>Inventory</h1>
        <RouterLink v-if="canManage" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800" to="/inventories/create">Create Inventory</RouterLink>
      </div>
      <div v-if="inventoryStore.inventories.length === 0" class="py-4 text-center text-slate-400">Loading</div>
      <div v-else>
        <div v-if="errorStore.successMessage" class="w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
            <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
        </div>
        <div class="mt-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
          <InventoryCard 
            v-for="inventory of inventoryStore.inventories" 
            :key="inventory.id" 
            :inventory="inventory" 
            :user1="canAdmin" 
            :user2="canManage" 
            :deleteInvetory="deleteInvetory"
          />
          <ConfirmDeleteModal
             :show="showDeleteModal"
             title="Delete invetory"
             :message="`Are you sure you want to delete ${selectedInvetory?.product?.name}?`"
             @confirm="confirmDelete"
             @cancel="showDeleteModal = false"
          />
        </div>
      </div>
  </BaseLayout>
</template>

<route lang="yaml">
name: inventories.index
meta:
  title: Inventory
</route>