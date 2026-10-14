<script setup>
const { title, value, description, color } = defineProps({
    title: String,
    value: Number,
    description: String,
    color: String
})
</script>

<template>
    <div class="bg-gray-50 rounded-lg p-4">
        <p class="text-sm text-slate-600">{{ title }}</p>
        <p class="text-3xl font-semibold" :class="color">{{ value }}</p>
        <p class="text-sm text-slate-500">{{ description }}</p>
    </div>
</template>