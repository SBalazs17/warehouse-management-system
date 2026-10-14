<script setup>
import { computed } from 'vue'

const props = defineProps({
    products: {
        type: Array,
        required: true
    }
})

const maxSold = computed(() => {
    if (!props.products?.length) return 0
    return Math.max(...props.products.map(p => p.order_items_sum_quantity ?? 0))
})

function getBarWidth(sold) {
    if (maxSold.value === 0) return '0%'
    return ((sold ?? 0) / maxSold.value) * 100 + '%'
}

const rankColors = [
    'bg-amber-400',
    'bg-slate-400',
    'bg-orange-400',
    'bg-sky-500',
    'bg-sky-500',
]

const rankTextColors = [
    'text-amber-600',
    'text-slate-500',
    'text-orange-600',
    'text-sky-600',
    'text-sky-600',
]
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 text-white">
            <h2 class="text-base font-semibold">Top 5 selling products</h2>
        </div>

        <div class="p-4">
            <div v-for="(product, index) in products" :key="product.id" class="mb-4 last:mb-0">

                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="text-sm font-bold w-5 text-center shrink-0" :class="rankTextColors[index]">
                            {{ index + 1 }}
                        </span>
                        <span class="text-sm font-medium text-slate-800 truncate" :title="product.name">
                            {{ product.name }}
                        </span>
                    </div>
                    <span class="text-sm font-semibold text-slate-600 shrink-0 ml-2">
                        {{ product.order_items_sum_quantity ?? 0 }} db
                    </span>
                </div>

                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-700 ease-out" :class="rankColors[index]"
                        :style="{ width: getBarWidth(product.order_items_sum_quantity) }">
                    </div>
                </div>

            </div>

            <p v-if="!products?.length" class="text-center text-slate-400 text-xs py-6">
                No sales data available yet.
            </p>
        </div>
    </div>
</template>