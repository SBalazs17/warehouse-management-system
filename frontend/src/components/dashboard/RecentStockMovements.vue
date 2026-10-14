<script setup>
defineProps({
    movements: Array
})

const typeLabels = {
    inbound: 'Inbound',
    outbound: 'Outbound',
    transfer: 'Transfer',
    return: 'Return'
}

function typeClass(type) {
    const classes = {
        inbound: 'text-green-800',
        outbound: 'text-red-800',
        transfer: 'text-blue-800',
        return: 'text-amber-800'
    }
    return classes[type] ?? 'bg-slate-100 text-slate-700'
}
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 text-white">
            <h2 class="text-base font-semibold">Recent stock movements</h2>
        </div>

        <div class="divide-y divide-slate-100">
            <RouterLink v-for="movement in movements" :key="movement.id"
                :to="{ name: 'stock_movements.show', params: { id: movement.id } }"
                class="flex justify-between items-center px-4 py-3 text-sm hover:bg-slate-50 transition-colors">
                <div>
                    <p class="font-medium text-slate-800">{{ movement.reference_number }}</p>
                    <p class="text-slate-500">{{ movement.partner?.name ?? '–' }}</p>
                </div>
                <span class="text-sm font-semibold px-2 rounded uppercase" :class="typeClass(movement.type)">
                    {{ typeLabels[movement.type] ?? movement.type }}
                </span>
            </RouterLink>

            <p v-if="!movements?.length" class="px-4 py-6 text-center text-slate-400 text-sm">
                No stock movements yet.
            </p>
        </div>
    </div>
</template>