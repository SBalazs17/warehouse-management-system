<script setup>
import BaseLayout from '@layouts/BaseLayout.vue';
import { onMounted, ref, computed } from 'vue';
import { useOrderStore } from '@stores/OrderStore.mjs';
import { useAuthStore } from '@stores/AuthStore.mjs';
import OrderMobileCard from '@components/orders/OrderMobileCard.vue';
import OrderTabletCard from '@components/orders/OrderTabletCard.vue';
import OrderTable from '@components/orders/OrderTable.vue';
import StatsCard from '@components/common/StatsCard.vue';

const orderStore = useOrderStore()
const authStore = useAuthStore()
const isLoaded = ref(false)
const search = ref('')
const statusFilter = ref('')
const partnerFilter = ref('')
const orderPartners = ref([])
const sortField = ref('id')
const sortOrder = ref('desc')
const isAdmin = computed(() => authStore.user?.role === 'admin')
const isManager = computed(() => authStore.user?.role === 'manager')

const totalOrders = computed(() => {
    return orderStore.orders.length
})

const pendingOrders = computed(() => {
    return orderStore.orders.filter(order => order.status === 'pending').length
})

const confirmedOrders = computed(() => {
    return orderStore.orders.filter(order => order.status === 'confirmed').length
})

const pickingOrders = computed(() => {
    return orderStore.orders.filter(order => order.status === 'picking').length
})

const completedOrders = computed(() => {
    return orderStore.orders.filter(order => order.status === 'done').length
})

const cancelledOrders = computed(() => {
    return orderStore.orders.filter(order => order.status === 'cancelled').length
})

async function applyFilter() {
    await orderStore.getOrders({
        search: search.value,
        status: statusFilter.value,
        partner_id: partnerFilter.value,
        sort_by: sortField.value,
        sort: sortOrder.value
    })
}

async function applySort(sort) {
    sortField.value = sort.sort_by
    sortOrder.value = sort.sort

    await orderStore.getOrders({
        search: search.value,
        status: statusFilter.value,
        partner_id: partnerFilter.value,
        sort_by: sortField.value,
        sort: sortOrder.value
    })
}

onMounted(async () => {
    await orderStore.getOrders()
    orderPartners.value = await orderStore.getOrderPartners({ export: true })
    isLoaded.value = true
})
</script>

<template>
    <BaseLayout>
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h1>Orders</h1>
            </div>
            <div v-if="isLoaded">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                    <StatsCard title="Total orders" :value="totalOrders" description="all orders"
                        color="text-slate-800" />
                    <StatsCard title="Pending" :value="pendingOrders" description="waiting for confirmation"
                        color="text-amber-800" />
                    <StatsCard title="Confirmed" :value="confirmedOrders" description="confirmed"
                        color="text-blue-800" />
                    <StatsCard title="Picking" :value="pickingOrders" description="currently being picked"
                        color="text-purple-800" />
                    <StatsCard title="Completed" :value="completedOrders" description="completed orders"
                        color="text-green-800" />
                    <StatsCard title="Cancelled" :value="cancelledOrders" description="cancelled orders"
                        color="text-yellow-800" />
                </div>
                <div class="flex items-center gap-3 mb-6 flex-wrap">

                    <input v-model="search" type="text" placeholder="Search (e.g. ORD-92)"
                        class="border border-slate-200 p-2 rounded-md flex-1" @input="applyFilter" />
                    <select v-model="statusFilter" class="border border-slate-200 p-2 rounded-md" @change="applyFilter">
                        <option value="">All statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="picking">Picking</option>
                        <option value="done">Done</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <select v-model="partnerFilter" class="border border-slate-200 p-2 rounded-md"
                        @change="applyFilter">
                        <option value="">All customers</option>

                        <option v-for="partner of orderPartners" :key="partner.id" :value="partner.id">
                            {{ partner.name }}
                        </option>
                    </select>


                    <RouterLink v-if="isAdmin || isManager" :to="{ name: 'orders.create' }"
                        class="bg-sky-700 text-white text-sm font-semibold border border-sky-800 hover:bg-sky-800 px-4 py-2 rounded-md">
                        + New order
                    </RouterLink>
                </div>
                <div class="md:hidden">
                    <OrderMobileCard :orders="orderStore.orders" />
                </div>
                <div class="hidden md:block lg:hidden">
                    <OrderTabletCard :orders="orderStore.orders" />
                </div>
                <div class="hidden lg:block">
                    <OrderTable :orders="orderStore.orders" @sort="applySort" />
                </div>
            </div>
            <div v-else class="text-slate-500 py-4">
                Loading...
            </div>
        </div>
    </BaseLayout>
</template>
<route lang="yaml">
name: orders.index
meta:
  title: Orders
</route>