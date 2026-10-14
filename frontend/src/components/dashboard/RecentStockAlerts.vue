<script setup>
defineProps({
    stockAlerts: {
        type: Array,
        required: true
    }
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
        <div class="bg-sky-700 px-4 py-3 text-white flex justify-between items-center">
            <h2 class="text-base font-semibold">Stock alerts (low stock)</h2>
            <RouterLink :to="{ name: 'stock_alerts.index' }" class="text-xs font-semibold hover:text-red-200">
                View all
            </RouterLink>
        </div>

        <div class="p-3 space-y-2">
            <RouterLink v-for="alert in stockAlerts" :key="alert.id"
                :to="{ name: 'stock_alerts.show', params: { id: alert.id } }"
                class="flex items-start gap-3 p-3 rounded-md border-l-4 transition-colors" :class="alert.is_resolved
                    ? 'border-l-green-400 bg-green-50 hover:bg-green-100'
                    : 'border-l-red-500 bg-red-50 hover:bg-red-100'">

                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-medium text-slate-800 truncate">
                            {{ alert.product?.name ?? 'Unknown product' }}
                        </p>
                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded uppercase shrink-0" :class="alert.is_resolved
                            ? 'text-green-700'
                            : 'text-red-700'">
                            {{ alert.is_resolved ? 'Resolved' : 'Active' }}
                        </span>
                    </div>

                    <p class="text-xs text-slate-500 mt-0.5">
                        SKU: {{ alert.product?.sku ?? '–' }}
                    </p>

                    <p class="text-sm text-slate-700 mt-1">
                        {{ alert.message }}
                    </p>

                    <p class="text-[11px] text-slate-400 mt-1">
                        {{ formatDate(alert.created_at) }}
                    </p>
                </div>
            </RouterLink>
        </div>

        <p v-if="!stockAlerts?.length" class="px-4 py-8 text-center text-green-600 text-sm">
            Every product is well stocked. No active alerts.
        </p>
    </div>
</template>