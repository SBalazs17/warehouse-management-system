<script setup>
defineProps({
    orders: Array
})
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 text-white">
            <h2 class="text-base font-semibold">Orders to pick</h2>
        </div>

        <div class="divide-y divide-slate-100">
            <RouterLink v-for="order in orders" :key="order.id" :to="{ name: 'orders.show', params: { id: order.id } }"
                class="flex justify-between items-center px-4 py-3 text-sm hover:bg-slate-50 transition-colors">
                <div>
                    <p class="font-medium text-slate-800">ORD-{{ order.id }}</p>
                    <p class="text-slate-500">{{ order.partner?.name ?? '–' }}</p>
                </div>
                <span
                    class="text-xs font-semibold px-2 py-0.5 rounded border bg-purple-100 text-purple-800 border-purple-200 uppercase">
                    Picking
                </span>
            </RouterLink>

            <p v-if="!orders?.length" class="px-4 py-6 text-center text-slate-400 text-sm">
                No orders waiting to be picked.
            </p>
        </div>
    </div>
</template>