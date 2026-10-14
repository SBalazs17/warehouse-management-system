<script setup>
import ConfirmDeleteModal from '@components/common/ConfirmDeleteModal.vue';
import InventoryCard from '@components/inventories/InventoryCard.vue';
import InventoryForm from '@components/inventories/InventoryForm.vue';
import BaseLayout from '@layouts/BaseLayout.vue';
import { useAuthStore } from '@stores/AuthStore.mjs';
import { useErrorStore } from '@stores/ErrorStore.mjs';
import { useInventoryStore } from '@stores/InventoryStore.mjs';
import { useLocationStore } from '@stores/LocationStore.mjs';
import { useProductStore } from '@stores/ProductStore.mjs';
import { onMounted, reactive, ref } from 'vue';

const user = useAuthStore();
const users = reactive({});
const errorStore = useErrorStore()
const inventories = useInventoryStore();
const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const showDeleteModal = ref(false);
const selectedInvetory = ref(null);
async function add(data)
{
  try{
    await inventories.inventorypost(data);
    errorStore.setSuccess('Invetory successfully created!');
      } catch (error){
        console.error(error);
      }
}
async function deleteInvetory(inventory) {
  selectedInvetory.value = inventory;
    showDeleteModal.value = true;
}
async function confirmDelete() {
    try {
        errorStore.message = null;
        const message = await useInventoryStore().inventorydelete(selectedInvetory.value.id);
        errorStore.setSuccess(message);
        setTimeout(() => {
            errorStore.clearSuccess(); 
        }, 6000);
        await inventories.inventoriesget(); 
    } catch (error) {
        const apiError = error.response?.data?.message || 'An error occurred during the deletion.';
        errorStore.message = apiError;
    } finally {
        showDeleteModal.value = false;
        selectedInvetory.value = null;
    }
}
onMounted(async()=>{
  await errorStore.clearSuccess()
  if(errorStore) errorStore.message = null;
  await useLocationStore().locationsGet()
  Object.assign(users,await user.fetchUser())
})
</script>
<template>
  <BaseLayout>
            <h1>New inventory</h1>
            <InventoryForm :products="useProductStore().products" :locations="useLocationStore().locations" :add="add" :errorStore="errorStore"/>
            
            <div v-if="inventories.inventories.length === 0" class="py-4 text-center text-slate-400">Loading</div>
            <div v-else>
            <div v-if="errorStore.successMessage" class="w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
              <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
            </div>
            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
              <InventoryCard v-for="inventory of useInventoryStore().inventories" :key="inventory.id" :inventory :user1="canAdmin" :user2="canManage" :deleteInvetory="deleteInvetory"/>
            </div>
            <ConfirmDeleteModal
             :show="showDeleteModal"
             title="Delete invetory"
             :message="`Are you sure you want to delete ${selectedInvetory?.product?.name}?`"
             @confirm="confirmDelete"
             @cancel="showDeleteModal = false"/>
             </div>
    </BaseLayout>
</template>

<route lang="yaml">
name: inventories.create
meta:
  title: Inventory create
</route>