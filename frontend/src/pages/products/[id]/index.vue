<script setup>
import ConfirmDeleteModal from "@components/common/ConfirmDeleteModal.vue";
import ProductTable from "@components/products/ProductTable.vue";
import BaseLayout from "@layouts/BaseLayout.vue";
import { useAuthStore } from "@stores/AuthStore.mjs";
import { useErrorStore } from "@stores/ErrorStore.mjs";
import { useProductStore } from "@stores/ProductStore.mjs";
import { onMounted, reactive, ref } from "vue";
import { useRoute } from "vue-router";

const errorStore = useErrorStore();
const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const route = useRoute();
const product = reactive({});
const category = reactive({});
const inventory = reactive([]);
const showDeleteModal = ref(false);
const selectedProductId = ref(null);
onMounted(async() => {
  await errorStore.clearSuccess()
  Object.assign(product, await useProductStore().productget(route.params.id))
  Object.assign(category, product.category)
  Object.assign(inventory ,product.inventories)
})
async function deleteProduct(id) {
  selectedProductId.value = id;
    showDeleteModal.value = true;
}
async function confirmDelete() {
    const message = await useProductStore().productdelete(selectedProductId.value);

    errorStore.setSuccess(message);

    showDeleteModal.value = false;
    selectedProductId.value = null;
}
</script>
<template>
    <BaseLayout>
            <div v-if="product.id" class="flex flex-col gap-1 my-2">
            <h1>Product {{ product.name }}</h1>
            <div v-if="errorStore.successMessage" class="w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
              <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
            </div>
            <ProductTable :id="product.id" :unit="product.unit" :min_stock="product.min_stock" :is_active="product.is_active" :category="category" :user1="canAdmin" :user2="canManage" :deleteProduct="deleteProduct" :sku="product.sku" :ean="product.ean" :name="product.name" :description="product.description" :unit_price="product.unit_price" :inventories="inventory"/>
            <ConfirmDeleteModal
             :show="showDeleteModal"
             title="Delete product"
             :message="`Are you sure you want to delete ${product.name}?`"
             @confirm="confirmDelete"
             @cancel="showDeleteModal = false"/>
             </div>
            <div v-else class="text-slate-500 py-4">
                 Loading...
            </div>
    </BaseLayout>
</template>

<route lang="yaml">
name: products.show
meta:
  title: Product details
</route>