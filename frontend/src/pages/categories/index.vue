<script setup>
import CategoryResponsiveList from '@components/categories/CategoryResponsiveList.vue'
import CategorySwitch from '@components/categories/CategorySwitch.vue'
import CategoryTable from '@components/categories/CategoryTable.vue'
import CategoryTree from '@components/categories/CategoryTree.vue'
import ConfirmDeleteModal from '@components/common/ConfirmDeleteModal.vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { useCategoryStore } from '@stores/CategoryStore.mjs'
import { useErrorStore } from '@stores/ErrorStore.mjs'
import { onMounted, ref } from 'vue'

const errorStore = useErrorStore()
const category = useCategoryStore()
const authStore = useAuthStore()
const canAdmin = ['admin'].includes(authStore.user?.role)
const canManage = ['admin', 'warehouse_manager'].includes(authStore.user?.role)
const viewMode = ref('Tree')
const showDeleteModal = ref(false);
const selectedCategory = ref(null);
onMounted(async () => {
    await errorStore.clearSuccess()
    await category.categoriesget()
})

function applyFilter(mode) {
    viewMode.value = mode
}
async function deleteCategory(category) {
  selectedCategory.value = category;
    showDeleteModal.value = true;
}
async function confirmDelete() {
    const message = await category.categorydelete(selectedCategory.value.id);

    errorStore.setSuccess(message);

    showDeleteModal.value = false;
    selectedCategory.value = null;
}
</script>

<template>
    <BaseLayout>

            <div class="flex items-center justify-between">
            <h1>Category</h1>
            <RouterLink v-if="canManage" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800" to="/categories/create">Create Category</RouterLink>
            </div>
            <div v-if="category.categories.length === 0" class="py-4 text-center text-slate-400">Loading</div>
            <div v-else>
            <CategorySwitch
              class="mb-2"
                @filter-change="applyFilter"
            />

           <div v-if="errorStore.successMessage" class="sm:mb-3 w-full md:w-[50%] lg:w-[30%] mt-5 m-auto text-center bg-green-100 border border-green-200 rounded-lg p-3">
                <p class="text-green-700 font-medium">{{ errorStore.successMessage }}</p>
            </div>
             <div v-if="viewMode === 'Table'">
                <div class="hidden md:block rounded-lg overflow-x-auto w-full">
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
            </div>
            <CategoryTree
                v-else-if="viewMode === 'Tree'"
                :categories="category.categories"
                :deleteCategory="deleteCategory"
                :user2="canManage"
                :user1="canAdmin"/>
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
name: categories.index
meta:
  title: Categories
</route>