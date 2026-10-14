<script setup>
defineProps({
    warehouses: {
        type: Array,
        required: true
    }
})

function getProgressBarColor(percentage) {
    if (percentage >= 80) return 'bg-red-500'
    if (percentage >= 40) return 'bg-amber-500'
    return 'bg-green-500'
}
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm overflow-hidden">
        <div class="bg-sky-700 text-white flex items-center px-4 py-2.5">
            <h2 class="text-base font-semibold">Warehouse Capacity & Zones</h2>
        </div>
        <div class="space-y-6 pt-4 px-4 pb-4">
            <div v-for="warehouse in warehouses" :key="warehouse.id"
                class="border-b border-slate-100 pb-4 last:border-0 last:pb-0">

                <h3 class="text-sm font-bold text-sky-800 mb-3">{{ warehouse.name }}</h3>

                <div class="space-y-3">
                    <div v-for="data in warehouse.zones" :key="data.zone" class="space-y-1">

                        <div class="flex justify-between text-xs font-medium text-slate-600">
                            <span>Zone {{ data.zone }}</span>
                            <span>{{ data.occupied }}/{{ data.total }} ({{ data.percent }}%)</span>
                        </div>

                        <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500"
                                :class="getProgressBarColor(data.percent)" :style="{ width: data.percent + '%' }">
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <p v-if="!warehouses?.length" class="text-center text-slate-400 text-sm py-4">
            No warehouses found.
        </p>
    </div>
</template>
