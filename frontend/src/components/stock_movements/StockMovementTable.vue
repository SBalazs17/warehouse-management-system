<script setup>
import { ref, computed } from 'vue'
import { useStockMovementStore } from '@stores/StockMovementStore.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'

const stockMovementStore = useStockMovementStore()
const authStore = useAuthStore()

defineProps({
    stockMovements: Array
})

const isAdmin = computed(() => authStore.user?.role === 'admin')

const emit = defineEmits(['sort'])
const sortField = ref('created_at')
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

function getTypeClass(type) {
    switch (type) {
        case 'inbound':
            return 'text-green-800 border-green-200'
        case 'outbound':
            return 'text-red-800 border-red-200'
        case 'transfer':
            return 'text-blue-800 border-blue-200'
        case 'return':
            return 'text-amber-800 border-amber-200'
        default:
            return 'text-slate-800 border-slate-200'
    }
}

function getTypeLabel(type) {
    switch (type) {
        case 'inbound':
            return 'Inbound'
        case 'outbound':
            return 'Outbound'
        case 'transfer':
            return 'Transfer'
        case 'return':
            return 'Return'
        default:
            return type
    }
}

function formatTotal(total) {
    return Number(total ?? 0).toFixed(2) + ' €'
}

async function deleteMovement(movement) {
    if (!confirm("Are you sure you want to delete this stock movement?")) {
        return
    }
    try {
        await stockMovementStore.deleteStockMovement(movement.id)
    } catch (error) {
        alert(error?.response?.data?.message ?? 'The stock movement could not be deleted.')
    }
}
</script>

<template>
    <div class="border border-slate-200 rounded-md overflow-x-auto">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-sky-700 border-b border-slate-200 text-white">
                    <th @click="sortBy('reference_number')" class="text-left ps-3 py-3 text-xs font-bold uppercaserap">
                        REFERENCE
                        <span v-if="sortField === 'reference_number'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>

                    <th @click="sortBy('created_at')"
                        class="text-left px-2 py-3 text-xs font-bold uppercase whitespace-nowrap">
                        CREATED AT
                        <span v-if="sortField === 'created_at'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>

                    <th @click="sortBy('type')" class="text-left px-2 py-3 text-xs font-bold uppercase">
                        TYPE
                        <span v-if="sortField === 'type'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>

                    <th @click="sortBy('source_warehouse_id')" class="text-left px-2 py-3 text-sm font-semibold">
                        SOURCE
                        <span v-if="sortField === 'source_warehouse_id'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('target_warehouse_id')" class="text-left px-2 py-3 text-sm font-semibold">
                        TARGET
                        <span v-if="sortField === 'target_warehouse_id'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('partner_name')" class="text-left px-2 py-3 text-sm font-semibold">
                        PARTNER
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
                    <th @click="sortBy('total')" class="text-right px-2 py-3 text-sm font-semibold">
                        TOTAL
                        <span v-if="sortField === 'total'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th @click="sortBy('created_by')" class="text-left px-2 py-3 text-sm font-semibold">
                        CREATED BY
                        <span v-if="sortField === 'created_by'">
                            {{ sortOrder === 'asc' ? '▲' : '▼' }}
                        </span>
                    </th>
                    <th class="text-center px-2 py-3 text-sm font-semibold">
                        ACTIONS
                    </th>
                </tr>
            </thead>

            <tbody>
                <tr v-for="movement of stockMovements" :key="movement.id"
                    class="border-b border-slate-200 bg-white last:border-b-0 hover:bg-slate-50 transition-colors">
                    <td class="ps-3 py-3 text-sm font-medium whitespace-nowrap">
                        <RouterLink :to="{
                            name: 'stock_movements.show',
                            params: { id: movement.id }
                        }" class="hover:text-sky-700 transition-colors">
                            {{ movement.reference_number }}
                        </RouterLink>
                    </td>

                    <td class="px-2 py-3 text-sm whitespace-nowrap">
                        {{ movement.created_at }}
                    </td>

                    <td class="px-2 py-3 text-sm">
                        <span class="font-semibold px-2 py-1 text-sm whitespace-nowrap"
                            :class="getTypeClass(movement.type)">
                            {{ getTypeLabel(movement.type) }}
                        </span>
                    </td>

                    <td class="px-2 py-3 text-sm whitespace-nowrap">
                        {{ movement.source_warehouse?.name ?? '–' }}
                    </td>

                    <td class="px-2 py-3 text-sm whitespace-nowrap">
                        {{ movement.target_warehouse?.name ?? '–' }}
                    </td>

                    <td class="px-2 py-3 text-sm whitespace-nowrap">
                        {{ movement.partner?.name ?? '–' }}
                    </td>

                    <td class="px-2 py-3 text-sm text-center">
                        {{ movement.items?.length ?? 0 }}
                    </td>

                    <td class="px-2 py-3 text-sm text-right whitespace-nowrap font-medium">
                        {{ formatTotal(movement.total) }}
                    </td>

                    <td class="px-2 py-3 text-sm whitespace-nowrap">
                        {{ movement.user?.name ?? '–' }}
                    </td>

                    <td class="px-2 py-2">
                        <div class="flex items-center justify-center gap-2">
                            <RouterLink :to="{
                                name: 'stock_movements.show',
                                params: { id: movement.id }
                            }" class="p-2 rounded text-slate-500 hover:text-sky-600 hover:bg-slate-100 transition-colors"
                                title="View">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </RouterLink>

                            <RouterLink v-if="isAdmin"
                                :to="{ name: 'stock_movements.edit', params: { id: movement.id } }"
                                class="p-2 rounded text-slate-500 hover:text-amber-600 hover:bg-slate-100 transition-colors"
                                title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </RouterLink>

                            <button v-if="isAdmin" @click.prevent="deleteMovement(movement)"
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

                <tr v-if="stockMovements.length === 0">
                    <td colspan="10" class="px-4 py-10 text-center text-sm text-slate-500 bg-white">
                        No stock movements found.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>