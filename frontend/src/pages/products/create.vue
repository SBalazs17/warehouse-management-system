<script setup>
import ConfirmDeleteModal from '@components/common/ConfirmDeleteModal.vue';
import ProductCard from '@components/products/ProductCard.vue';
import ProductForm from '@components/products/ProductForm.vue';
import BaseLayout from '@layouts/BaseLayout.vue';
import { useAuthStore } from '@stores/AuthStore.mjs';
import { useCategoryStore } from '@stores/CategoryStore.mjs';
import { useErrorStore } from '@stores/ErrorStore.mjs';
import { useProductStore } from '@stores/ProductStore.mjs';
import { onMounted, ref } from 'vue';

const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const errorStore = useErrorStore()
const products = useProductStore();
const categories =useCategoryStore();
const showDeleteModal = ref(false);
const selectedProduct = ref(null);
async function add(data)
{
  try {
      await products.productpost(data);
      errorStore.setSuccess('Product successfully created!');
      setTimeout(() => {
            errorStore.clearSuccess(); 
        }, 6000);
      } catch (error){
        console.error(error);
      }
}
async function deleteProduct(product) {
  selectedProduct.value = product;
    showDeleteModal.value = true;
}
async function confirmDelete() {
    const message = await products.productdelete(selectedProduct.value.id);

    errorStore.setSuccess(message);

    showDeleteModal.value = false;
    selectedProduct.value = null;
}
onMounted(async()=>{
  await errorStore.clearSuccess()
  await categories.categoriesget()
})
</script>
<template>
    <BaseLayout>
            <h1>New product</h1>
            <ProductForm :categories="categories.categories" :add="add" :errorStore="errorStore"/>
            <div v-if="products.products.length === 0" class="py-4 text-center text-slate-400">Loading</div>
            <div v-else>
            <div v-if="errorStore.successMessage" class="mb-3 w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
              <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
            </div>
            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            <ProductCard v-for="product of products.products" :key="product.id" :product :user1="canAdmin" :user2="canManage" :deleteProduct="deleteProduct"/>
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
name: products.create
meta:
  title: Product create
</route>