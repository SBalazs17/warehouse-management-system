<script setup>
import ConfirmDeleteModal from "@components/common/ConfirmDeleteModal.vue";
import InventoryTable from "@components/inventories/InventoryTable.vue";
import BaseLayout from "@layouts/BaseLayout.vue";
import { useAuthStore } from "@stores/AuthStore.mjs";
import { useErrorStore } from "@stores/ErrorStore.mjs";
import { useInventoryStore } from "@stores/InventoryStore.mjs";
import { onMounted, reactive, ref } from "vue";
import { useRoute } from "vue-router";

const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const errorStore = useErrorStore();
const route = useRoute();
const product = reactive({});
const inventory = reactive({});
const warehouse = reactive({});
const location = reactive({});
const showDeleteModal = ref(false);
const selectedInvetoryId = ref(null);
onMounted(async() => {
  await errorStore.clearSuccess()
  if(errorStore) errorStore.message = null;
  Object.assign(inventory, await useInventoryStore().inventoryget(route.params.id))
  Object.assign(product, inventory.product)
  Object.assign(warehouse, inventory.warehouse)
  Object.assign(location, inventory.location)
})
async function deleteInvetory(id) {
  selectedInvetoryId.value = id;
    showDeleteModal.value = true;
}
async function confirmDelete() {
    try {
        if(errorStore) errorStore.message = null;
        const message = await useInventoryStore().inventorydelete(selectedInvetoryId.value);
        errorStore.setSuccess(message);
    } catch (error) {
        const apiError = error.response?.data?.message || 'An error occurred during the deletion.';
        if(errorStore) errorStore.message = apiError;
    } finally {
        showDeleteModal.value = false;
        selectedInvetoryId.value = null;
    }
}
</script>
<template>
    <BaseLayout>
            <div v-if="inventory.id" class="flex flex-col gap-1 my-2">
            <h1>Inventory quantity:{{ inventory.quantity }}</h1>
            <div v-if="errorStore.successMessage" class="w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
                <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
            </div>
            <InventoryTable :id="inventory.id" :quantity="inventory.quantity" :reserved_quantity="inventory.reserved_quantity" :product :warehouse :location :user1="canAdmin" :user2="canManage" :deleteInvetory="deleteInvetory"/>
            <ConfirmDeleteModal
             :show="showDeleteModal"
             title="Delete invetory"
             :message="`Are you sure you want to delete ${inventory.quantity}?`"
             @confirm="confirmDelete"
             @cancel="showDeleteModal = false"/>
            </div>
            <div v-else class="text-slate-500 py-4">
                 Loading...
            </div>
    </BaseLayout>
</template>

<route lang="yaml">
name: inventories.show
meta:
  title: Inventory details
</route>