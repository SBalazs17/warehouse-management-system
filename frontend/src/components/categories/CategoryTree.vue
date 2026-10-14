<script setup>
import { computed } from 'vue';
import CategoryTreeItem from './CategoryTreeItem.vue';

const props = defineProps({
    categories: Object,
    user1: Boolean,
    user2: Boolean,
    deleteCategory: Function
})
const rootCategories = computed(() => {
    return props.categories.filter(
        category => category.parent === null
    )
})
</script>

<template>

      <div class="p-4">

        <div class="bg-sky-700 rounded-lg text-white text-center">
            <h2 class="text-2xl font-bold mb-4">
                Categories tree
            </h2>
        </div>

        <ul>
            <CategoryTreeItem
                v-for="category in rootCategories"
                :key="category.id"
                :category="category"
                :categories="categories"
                :user1="props.user1"
                :user2="props.user2"
                :deleteCategory="props.deleteCategory"
            />
        </ul>

    </div>
</template>