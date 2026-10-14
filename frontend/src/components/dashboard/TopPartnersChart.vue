<script setup>
import { computed } from 'vue'

const props = defineProps({
    partners: {
        type: Array,
        required: true
    }
})

const maxRevenue = computed(() => {
    if (!props.partners?.length) return 0
    return Math.max(...props.partners.map(p => Number(p.total_revenue ?? 0)))
})

function getBarHeight(revenue) {
    if (maxRevenue.value === 0) return '0%'
    return (Number(revenue ?? 0) / maxRevenue.value) * 100 + '%'
}

function formatRevenue(revenue) {
    return Number(revenue ?? 0).toLocaleString('hu-HU', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }) + ' €'
}
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 text-white">
            <h2 class="text-base font-semibold">Top 5 partners (income)</h2>
        </div>

        <div class="p-4">
            <div class="flex items-end justify-around gap-3 h-56 border-b border-slate-200 pb-2">

                <div v-for="partner in partners" :key="partner.id"
                    class="flex flex-col items-center justify-end h-full w-full min-w-0 group relative">

                    <span
                        class="text-[10px] sm:text-xs font-semibold text-slate-700 mb-1 text-center break-words leading-tight">
                        {{ formatRevenue(partner.total_revenue) }}
                    </span>

                    <div class="w-full max-w-14 bg-sky-600 group-hover:bg-sky-500 rounded-t transition-all duration-700 ease-out min-h-[4px]"
                        :style="{ height: getBarHeight(partner.total_revenue) }">
                    </div>
                </div>

            </div>

            <div class="flex justify-around gap-3 mt-2">
                <div v-for="partner in partners" :key="'label-' + partner.id" class="w-full  min-w-0 text-center">
                    <span class="text-[11px] text-slate-500 truncate block px-1 max-w-14 w-full mx-auto"
                        :title="partner.name">
                        {{ partner.name }}
                    </span>
                </div>
            </div>

            <p v-if="!partners?.length" class="text-center text-slate-400 text-xs py-6">
                No revenue data available yet.
            </p>
        </div>
    </div>
</template>