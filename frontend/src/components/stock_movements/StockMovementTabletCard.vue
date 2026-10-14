<script setup>
import { computed } from 'vue'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { useStockMovementStore } from '@stores/StockMovementStore.mjs'

defineProps({
    stockMovements: Array
})

const stockMovementStore = useStockMovementStore()
const authStore = useAuthStore()

const isAdmin = computed(() => authStore.user?.role === 'admin')
const isManager = computed(() => authStore.user?.role === 'manager')

function getTypeClass(type) {
    switch (type) {
        case 'inbound':
            return 'bg-green-100 text-green-800 border-green-200'
        case 'outbound':
            return 'bg-red-100 text-red-800 border-red-200'
        case 'transfer':
            return 'bg-blue-100 text-blue-800 border-blue-200'
        case 'return':
            return 'bg-amber-100 text-amber-800 border-amber-200'
        default:
            return 'bg-slate-100 text-slate-800 border-slate-200'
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
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div v-for="movement of stockMovements" :key="movement.id"
            class="bg-white border border-slate-200 rounded-md flex flex-col justify-between overflow-hidden">
            <div>
                <div
                    class="flex justify-between items-start rounded-t-md bg-sky-700 border-sky-800 text-white gap-2 p-4 mb-3">
                    <RouterLink :to="{
                        name: 'stock_movements.show',
                        params: { id: movement.id }
                    }"
                        class="text-base font-bold text-white hover:text-sky-200 transition-colors break-words max-w-[65%]">
                        {{ movement.reference_number }}
                    </RouterLink>
                    <span
                        class="text-xs font-semibold px-2 py-0.5 rounded border uppercase tracking-wider whitespace-nowrap"
                        :class="getTypeClass(movement.type)">
                        {{ getTypeLabel(movement.type) }}
                    </span>
                </div>
                <div class="space-y-2 text-sm text-slate-650 p-4 mb-4">
                    <div class="flex justify-between border-b border-slate-100 pb-1">
                        <span class="text-slate-400 font-medium">Date:</span>
                        <span class="text-slate-800 text-right">
                            {{ movement.created_at }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b border-slate-100 pb-1">
                        <span class="text-slate-400 font-medium">Partner:</span>
                        <span class="text-slate-800 font-medium text-right">
                            {{ movement.partner?.name ?? '–' }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b border-slate-100 pb-1">
                        <span class="text-slate-400 font-medium">Source:</span>
                        <span class="text-slate-800 text-right">
                            {{ movement.source_warehouse?.name ?? '–' }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b border-slate-100 pb-1">
                        <span class="text-slate-400 font-medium">Target:</span>
                        <span class="text-slate-800 text-right">
                            {{ movement.target_warehouse?.name ?? '–' }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b border-slate-100 pb-1">
                        <span class="text-slate-400 font-medium">Items:</span>
                        <span class="text-slate-800 font-medium">
                            {{ movement.items?.length ?? 0 }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b border-slate-100 pb-1">
                        <span class="text-slate-400 font-medium">Total:</span>
                        <span class="text-slate-800 font-semibold text-right">
                            {{ formatTotal(movement.total) }}
                        </span>
                    </div>

                    <div class="flex justify-between pt-1">
                        <span class="text-slate-400 font-medium">Created by:</span>
                        <span class="text-slate-800">
                            {{ movement.user?.name ?? '–' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-1 px-4 pb-4">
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

                <RouterLink v-if="isAdmin || isManager" :to="{
                    name: 'stock_movements.edit',
                    params: { id: movement.id }
                }" class="p-2 rounded text-slate-500 hover:text-amber-600 hover:bg-slate-100 transition-colors"
                    title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </RouterLink>

                <button v-if="isAdmin" @click="deleteMovement(movement)"
                    class="p-2 rounded text-slate-400 hover:text-red-500/80 hover:bg-slate-100 transition-colors"
                    title="Delete">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>