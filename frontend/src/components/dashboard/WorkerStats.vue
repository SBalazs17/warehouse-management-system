<script setup>
import StatsCard from '@components/common/StatsCard.vue'

defineProps({
    dashboard: Object
})
</script>

<template>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
        <StatsCard title="Picking tasks" :value="dashboard.picking_count" description="Orders to pick"
            color="text-purple-600" />
        <StatsCard title="Putaway tasks" :value="dashboard.putaway_count" description="Inbound movements to place"
            color="text-sky-600" />
        <StatsCard title="Low stock items" :value="dashboard.low_stock_products?.length ?? 0"
            description="Below minimum" color="text-red-600" />
    </div>
</template>