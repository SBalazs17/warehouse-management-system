<script setup>
defineProps({
    orders: Array
})

function getStatusClass(status) {
    switch (status) {
        case 'pending': return 'text-amber-800 border-amber-200'
        case 'confirmed': return 'text-blue-800 border-blue-200'
        case 'picking': return 'text-purple-800 border-purple-200'
        case 'done': return 'text-green-800 border-green-200'
        case 'cancelled': return 'text-yellow-800 border-yellow-200'
        default: return 'text-slate-800 border-slate-200'
    }
}
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 text-white">
            <h2 class="text-base font-semibold">Recent orders</h2>
        </div>

        <div class="divide-y divide-slate-100">
            <RouterLink v-for="order in orders" :key="order.id" :to="{ name: 'orders.show', params: { id: order.id } }"
                class="flex justify-between items-center px-4 py-3 text-sm hover:bg-slate-50 transition-colors">
                <div>
                    <p class="font-medium text-slate-800">ORD-{{ order.id }}</p>
                    <p class="text-slate-500">{{ order.partner?.name ?? '–' }}</p>
                </div>
                <span class="text-sm font-semibold px-2 uppercase" :class="getStatusClass(order.status)">
                    {{ order.status }}
                </span>
            </RouterLink>

            <p v-if="!orders?.length" class="px-4 py-6 text-center text-slate-400 text-sm">
                No orders yet.
            </p>
        </div>
    </div>
</template>