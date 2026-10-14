<script setup>
import { computed } from 'vue'
import StatsCard from '@components/common/StatsCard.vue'

const props = defineProps({
    dashboard: Object
})

const orders = computed(() => props.dashboard?.orders ?? {})
const stockMovements = computed(() => props.dashboard?.stock_movements ?? {})
const products = computed(() => props.dashboard?.products ?? {})
const partners = computed(() => props.dashboard?.partners ?? {})
</script>

<template>
    <div>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4 mb-6">
            <StatsCard title="Total orders" :value="orders.total" description="All time" color="text-sky-600" />
            <StatsCard title="Pending" :value="orders.pending" description="Awaiting confirmation"
                color="text-amber-600" />
            <StatsCard title="Picking" :value="orders.picking" description="In progress" color="text-purple-600" />
            <StatsCard title="Completed" :value="orders.done" description="Done orders" color="text-green-600" />
            <StatsCard title="Stock movements" :value="stockMovements.total" description="All time"
                color="text-sky-600" />
            <StatsCard title="Today's movements" :value="stockMovements.today" description="Since midnight"
                color="text-slate-700" />
            <StatsCard title="Products" :value="products.total" description="In catalog" color="text-sky-600" />
            <StatsCard title="Active partners" :value="partners.active" description="Customers & suppliers"
                color="text-green-600" />
        </div>
    </div>
</template>