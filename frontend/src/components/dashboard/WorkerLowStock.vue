<script setup>
defineProps({
    products: Array
})
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 text-white">
            <h2 class="text-base font-semibold">Low stock products</h2>
        </div>

        <div class="divide-y divide-slate-100">
            <div v-for="(product, index) in products" :key="index"
                class="flex justify-between items-center px-4 py-3 text-sm">
                <p class="font-medium text-slate-800">{{ product.name }}</p>
                <span class="text-xs font-semibold text-red-700">
                    {{ product.quantity }} / min. {{ product.min_stock }}
                </span>
            </div>

            <p v-if="!products?.length" class="px-4 py-6 text-center text-slate-400 text-sm">
                Everything is well stocked. 👍
            </p>
        </div>
    </div>
</template>