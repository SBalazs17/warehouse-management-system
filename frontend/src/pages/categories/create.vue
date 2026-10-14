<script setup>
import CategoryForm from '@components/categories/CategoryForm.vue';
import CategoryResponsiveList from '@components/categories/CategoryResponsiveList.vue';
import CategoryTable from '@components/categories/CategoryTable.vue';
import ConfirmDeleteModal from '@components/common/ConfirmDeleteModal.vue';
import BaseLayout from '@layouts/BaseLayout.vue';
import { useAuthStore } from '@stores/AuthStore.mjs';
import { useCategoryStore } from '@stores/CategoryStore.mjs';
import { useErrorStore } from '@stores/ErrorStore.mjs';
import { onMounted, ref } from 'vue';

const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const errorStore = useErrorStore()
const category = useCategoryStore()
const showDeleteModal = ref(false);
const selectedCategory = ref(null);
async function add(data)
{
    try{
        await category.categorypost(data);
        errorStore.setSuccess('Category successfully created!');
        setTimeout(() => {
            errorStore.clearSuccess(); 
        }, 6000);
    } catch (error){
      console.error(error);
    }
}
async function deleteCategory(category) {
  selectedCategory.value = category;
    showDeleteModal.value = true;
}
async function confirmDelete() {
    const message2 = await category.categorydelete(selectedCategory.value.id);

    errorStore.setSuccess(message2);

    showDeleteModal.value = false;
    selectedCategory.value = null;
}
onMounted(async()=>{
    await errorStore.clearSuccess()
})
</script>
<template>
    <BaseLayout>
            <h1>New category</h1>
            <CategoryForm :categories="useCategoryStore().categories" :add="add" :errorStore="errorStore"/>
            <div v-if="category.categories.length === 0" class="py-4 text-center text-slate-400">Loading</div>
            <div v-else>
            <div v-if="errorStore.successMessage" class="w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
                <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
            </div>
            <div class="hidden md:block overflow-x-auto w-full">
                <CategoryTable
                :categories="category.categories"
                :deleteCategory="deleteCategory"
                :user2="canManage"
                :user1="canAdmin"
                class="min-w-full"/>
            </div>
            <div class="block md:hidden space-y-3">
                <CategoryResponsiveList
                :categories="category.categories"
                :canManage="canManage"
                :canAdmin="canAdmin"
                @delete="deleteCategory"/>
            </div>
            <ConfirmDeleteModal
            :show="showDeleteModal"
            title="Delete category"
            :message="`Are you sure you want to delete ${selectedCategory?.name}?`"
            @confirm="confirmDelete"
            @cancel="showDeleteModal = false"/>
            </div>
    </BaseLayout>
</template>

<route lang="yaml">
name: categories.create
meta:
  title: Category create
</route>