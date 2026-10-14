<script setup>
import ConfirmDeleteModal from '@components/common/ConfirmDeleteModal.vue';
import ProductCard from '@components/products/ProductCard.vue';
import ProductFilter from '@components/products/ProductFilter.vue';
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs';
import { useErrorStore } from "@stores/ErrorStore.mjs";
import { useProductStore } from '@stores/ProductStore.mjs';
import { onMounted, ref } from 'vue';

const errorStore = useErrorStore();
const productStore = useProductStore();
const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const showDeleteModal = ref(false);
const selectedProduct = ref(null);
onMounted(async() => {
    await productStore.productsget()
})
function filterProducts(filters) {
    productStore.productsget(filters)
}
async function deleteProduct(product) {
  selectedProduct.value = product;
    showDeleteModal.value = true;
}
async function confirmDelete() {
    const message = await productStore.productdelete(selectedProduct.value.id);

    errorStore.setSuccess(message);

    showDeleteModal.value = false;
    selectedProduct.value = null;
}
onMounted(async()=>{
  await errorStore.clearSuccess()
})
</script>

<template>
  <BaseLayout>
      <div class="flex items-center justify-between">
      <h1>Product</h1>
      <RouterLink v-if="canManage" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800" to="/products/create">Create Product</RouterLink>
      </div>
      <ProductFilter class="mt-3"
            @filter="filterProducts"
        />
      <div v-if="productStore.products.length === 0" class="py-4 text-center text-slate-400">Loading</div>
      <div v-else>
        <div v-if="errorStore.successMessage" class="mb-3 w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
            <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
        </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
      <ProductCard v-for="product of useProductStore().products" :key="product.id" :deleteProduct="deleteProduct" :product :user1="canAdmin" :user2="canManage" />
      <ConfirmDeleteModal
             :show="showDeleteModal"
             title="Delete product"
             :message="`Are you sure you want to delete ${selectedProduct?.name}?`"
             @confirm="confirmDelete"
             @cancel="showDeleteModal = false"/>
      </div>
      </div>
    </BaseLayout>
</template>

<route lang="yaml">
name: products.index
meta:
  title: Product
</route>