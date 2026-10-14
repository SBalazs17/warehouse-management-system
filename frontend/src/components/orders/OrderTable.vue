<script setup>
import { ref } from 'vue'
import { useOrderStore } from '@stores/OrderStore.mjs';
import { useAuthStore } from '@stores/AuthStore.mjs';
import { computed } from 'vue';

const orderStore = useOrderStore()
const authStore = useAuthStore()

const { orders } = defineProps({
    orders: Array
})

const isAdmin = computed(() => authStore.user?.role === 'admin')
const isWarehouseManager = computed(() => authStore.user?.role === 'warehouse_manager')
const isManager = computed(() => authStore.user?.role === 'manager')

const emit = defineEmits(['sort'])
const sortField = ref('id')
const sortOrder = ref('desc')

function sortBy(field) {
    if (sortField.value === field) {
        sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc'
    } else {
        sortField.value = field
        sortOrder.value = 'asc'
    }

    emit('sort', {
        sort_by: sortField.value,
        sort: sortOrder.value
    })
}

function formatTotal(total) {
    return Number(total ?? 0).toFixed(2) + ' €'
}

async function destroyOrder(id) {
    if (!confirm(`Are you sure you want to delete order "${id}"?`)) return

    try {
        await orderStore.deleteOrder(id)
    } catch (error) {
        alert(error?.response?.data?.message ?? 'A rendelés nem törölhető.')
    }
}
</script>

<template>
    <div class="border border-slate-200 rounded-md overflow-x-auto">
        <table class="w-full table-auto">
            <thead>
                <tr class="border-b border-slate-200">
                    <th @click="sortBy('id')" class="text-left ps-3 py-3 text-sm font-semibold">
                        ORDER NO
                        <span v-if="sortField === 'id'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('partner_name')" class="text-left px-2 py-3 text-sm font-semibold">
                        CUSTOMER
                        <span v-if="sortField === 'partner_name'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('items')" class="text-right px-2 py-3 text-sm font-semibold">
                        ITEMS
                        <span v-if="sortField === 'items'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('quantity')" class="text-right px-2 py-3 text-sm font-semibold">
                        QTY
                        <span v-if="sortField === 'quantity'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('status')" class="text-left px-2 py-3 text-sm font-semibold">
                        STATUS
                        <span v-if="sortField === 'status'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('total')" class="text-right px-2 py-3 text-sm font-semibold">
                        TOTAL
                        <span v-if="sortField === 'total'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('expected_date')" class="text-left px-2 py-3 text-sm font-semibold">
                        EXPECTED
                        <span v-if="sortField === 'expected_date'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('created_by')" class="text-left px-2 py-3 text-sm font-semibold">
                        CREATED BY
                        <span v-if="sortField === 'created_by'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('created_at')" class="text-left px-2 py-3 text-sm font-semibold">
                        CREATED AT
                        <span v-if="sortField === 'created_at'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th class="text-center px-2 py-3 text-sm font-semibold">
                        ACTIONS
                    </th>
                </tr>
            </thead>

            <tbody class="bg-white">
                <tr v-for="order in orders" :key="order.id"
                    class="border-b border-slate-200 last:border-b-0 hover:bg-slate-50">

                    <td class="ps-3 py-2 text-sm font-medium">
                        <RouterLink :to="{ name: 'orders.show', params: { id: order.id } }"
                            class="hover:text-sky-700 transition-colors">
                            ORD-{{ order.id }}
                        </RouterLink>
                    </td>
                    <td class="px-2 py-2 text-sm">
                        {{ order.partner?.name }}
                    </td>
                    <td class="px-2 py-2 text-sm text-right">
                        {{ order.items_count }}
                    </td>
                    <td class="px-2 py-2 text-sm text-right">
                        {{ order.total_quantity }}
                    </td>
                    <td class="px-2 py-2 text-sm">
                        {{ order.status }}
                    </td>
                    <td class="px-2 py-2 text-sm text-right">
                        {{ formatTotal(order.total) }}
                    </td>
                    <td class="px-2 py-2 text-sm">
                        {{ order.expected_date }}
                    </td>
                    <td class="px-2 py-2 text-sm">
                        {{ order.user?.name }}
                    </td>
                    <td class="px-2 py-2 text-sm">
                        {{ order.created_at }}
                    </td>

                    <td class="px-2 py-2">
                        <div class="flex items-center justify-center gap-2">
                            <RouterLink :to="{ name: 'orders.show', params: { id: order.id } }"
                                class="p-2 rounded text-slate-500 hover:text-sky-600 hover:bg-slate-100 transition-colors"
                                title="View">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </RouterLink>
                            <RouterLink v-if="isAdmin || isWarehouseManager || isManager"
                                :to="{ name: 'orders.edit', params: { id: order.id } }"
                                class="p-2 rounded text-slate-500 hover:text-amber-600 hover:bg-slate-100 transition-colors"
                                title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </RouterLink>
                            <button v-if="isAdmin" @click.prevent="destroyOrder(order.id)"
                                class="p-2 rounded text-slate-400 hover:text-red-500/80 hover:bg-slate-100 transition-colors"
                                title="Delete">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>