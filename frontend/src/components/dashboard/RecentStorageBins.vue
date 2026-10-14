<script setup>
defineProps({
    bins: Array
})

function formatDate(date) {
    if (!date) return '–'
    return new Date(date).toLocaleString('hu-HU', {
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    })
}
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 text-white">
            <h2 class="text-base font-semibold">Recently updated storage bins</h2>
        </div>

        <div class="divide-y divide-slate-100">
            <div v-for="bin in bins" :key="bin.id" class="flex items-center justify-between px-4 py-3 text-sm">

                <div class="flex items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full shrink-0"
                        :class="bin.is_occupied ? 'bg-red-500' : 'bg-green-500'">
                    </span>

                    <div>
                        <p class="font-medium text-slate-800">
                            {{ bin.warehouse?.name ?? '–' }} · {{ bin.zone }}/{{ bin.code }}
                        </p>
                        <p class="text-slate-500 text-xs">
                            {{ bin.is_occupied ? 'Occupied' : 'Free' }} · updated {{ formatDate(bin.updated_at) }}
                        </p>
                    </div>
                </div>

            </div>

            <p v-if="!bins?.length" class="px-4 py-6 text-center text-slate-400 text-sm">
                No storage bin activity yet.
            </p>
        </div>
    </div>
</template>