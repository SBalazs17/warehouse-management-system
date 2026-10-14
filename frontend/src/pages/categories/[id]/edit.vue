<script setup>
import CategoryCard from '@components/categories/CategoryCard.vue'
import CategoryForm from '@components/categories/CategoryForm.vue'
import ConfirmDeleteModal from '@components/common/ConfirmDeleteModal.vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { useCategoryStore } from '@stores/CategoryStore.mjs'
import { useErrorStore } from '@stores/ErrorStore.mjs'
import { onMounted, reactive, ref } from 'vue'
import { useRoute } from 'vue-router'

const errorStore = useErrorStore()
const categoryStore = useCategoryStore()
const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const route = useRoute()
const category = reactive({})
const showDeleteModal = ref(false);
const selectedCategoryId = ref(null);

onMounted(async () => {
    await errorStore.clearSuccess()
    Object.assign(category,await categoryStore.categoryget(route.params.id))
})

async function put(data) {
    try{
        await categoryStore.categoryput(route.params.id, data)
        errorStore.setSuccess('Category successfully updated!');
        setTimeout(() => {
            errorStore.clearSuccess(); 
        }, 6000);
        const updatedCategory = await categoryStore.categoryget(route.params.id)
        Object.assign(category, updatedCategory)
    } catch (error){
        console.error(error);
    }
}

async function deleteCategory(id) {
  selectedCategoryId.value = id;
    showDeleteModal.value = true;
}
async function confirmDelete() {
    const message = await categoryStore.categorydelete(selectedCategoryId.value);

    errorStore.setSuccess(message);

    showDeleteModal.value = false;
    selectedCategoryId.value = null;
}
</script>
<template>
    <BaseLayout>
            <div v-if="category.id" class="flex flex-col gap-1 my-2">
            <h1 class="text-6xl my-10">Edit category</h1>
            <CategoryForm :categories="useCategoryStore().categories" :add="put" :errorStore="errorStore"/>
            <div v-if="errorStore.successMessage" class="mb-3 w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
                <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
            </div>
            <CategoryCard :id="category.id" :name="category.name" :description="category.description" :parent="category.parent" :username="category.creates?.name" :userId="category.creates?.id" :categoryId="category.id" :deleteCategory="deleteCategory" :user1="canAdmin" :user2="canManage"/>
            <ConfirmDeleteModal
            :show="showDeleteModal"
            title="Delete category"
            :message="`Are you sure you want to delete ${category.name}?`"
            @confirm="confirmDelete"
            @cancel="showDeleteModal = false"/>
            </div>
            <div v-else class="text-slate-500 py-4">
                 Loading...
            </div>
    </BaseLayout>
</template>

<route lang="yaml">
name: categories.edit
meta:
  title: Category edit
</route>