<script setup>
import { computed } from 'vue'

const props = defineProps({
    locations: {
        type: Array,
        required: true
    }
})

const colors = ['#0284c7', '#f59e0b', '#10b981', '#8b5cf6', '#ef4444']

const total = computed(() =>
    props.locations.reduce((sum, loc) => sum + Number(loc.inventories_sum_quantity ?? 0), 0)
)

const segments = computed(() => {
    const circumference = 2 * Math.PI * 30
    let offset = 0

    return props.locations.map((location, index) => {
        const value = Number(location.inventories_sum_quantity ?? 0)
        const percentage = total.value > 0 ? value / total.value : 0
        const dash = percentage * circumference

        const segment = {
            location,
            color: colors[index] ?? '#94a3b8',
            dashArray: `${dash} ${circumference - dash}`,
            dashOffset: -offset,
            percentage: Math.round(percentage * 100),
        }

        offset += dash
        return segment
    })
})
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 text-white">
            <h2 class="text-base font-semibold">Top 5 warehouses (inventory quantity)</h2>
        </div>

        <div class="p-2 pt-4 flex flex-col md:flex-row items-center gap-6">

            <svg viewBox="0 0 140 140" class="w-40 h-40 shrink-0 -rotate-90">
                <circle cx="70" cy="70" r="30" fill="none" stroke="#f1f5f9" stroke-width="60" />
                <circle v-for="segment in segments" :key="segment.location.id" cx="70" cy="70" r="30" fill="none"
                    :stroke="segment.color" stroke-width="60" :stroke-dasharray="segment.dashArray"
                    :stroke-dashoffset="segment.dashOffset" />
            </svg>

            <div class="flex-1 w-full min-w-0 space-y-2">
                <div v-for="segment in segments" :key="'legend-' + segment.location.id"
                    class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-3 h-3 rounded-full shrink-0" :style="{ backgroundColor: segment.color }"></span>
                        <span class="text-slate-700 truncate"
                            :title="`${segment.location.warehouse?.name} – ${segment.location.zone}/${segment.location.code}`">
                            {{ segment.location.warehouse?.name }} – {{ segment.location.zone }}/{{
                                segment.location.code }}
                        </span>
                    </div>
                    <span class="font-semibold text-slate-800 shrink-0 ml-2">
                        {{ segment.percentage }}%
                    </span>
                </div>
            </div>

            <p v-if="!locations?.length" class="text-center text-slate-400 text-xs py-6 w-full">
                No inventory data available yet.
            </p>

        </div>
    </div>
</template>