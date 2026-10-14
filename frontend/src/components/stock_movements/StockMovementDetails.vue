<script setup>
import { useRouter } from 'vue-router'
import { useStockMovementStore } from '@stores/StockMovementStore.mjs'

const props = defineProps({
    movement: Object
})

const movementStore = useStockMovementStore()
const router = useRouter()

const typeLabels = {
    inbound: 'Inbound',
    outbound: 'Outbound',
    transfer: 'Transfer',
    return: 'Return'
}

function typeClass(type) {
    const classes = {
        inbound: 'text-green-800',
        outbound: 'text-red-800',
        transfer: 'text-blue-800',
        return: 'text-amber-800'
    }

    return classes[type] ?? 'bg-slate-100 text-slate-800 border-slate-200'
}

async function destroyMovement(movement) {
    if (!confirm(`Are you sure you want to delete "${movement.reference_number}"?`)) return

    try {
        await movementStore.deleteStockMovement(movement.id)
        router.push({ name: 'stock_movements.index' })
    } catch (error) {
        alert(error?.response?.data?.message ?? 'A készletmozgás nem törölhető.')
    }
}
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm text-sm text-slate-700 overflow-hidden">

        <div class="bg-sky-700 px-4 py-3 flex items-center justify-between border-b border-sky-800 text-white">
            <h2 class="text-base font-semibold text-white">
                Stock movement {{ movement.reference_number }}
            </h2>

            <div class="flex items-center gap-1">
                <RouterLink :to="{ name: 'stock_movements.index' }"
                    class="p-2 rounded text-white hover:text-sky-100 hover:bg-white/10 transition-colors" title="Back">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </RouterLink>

                <RouterLink :to="{ name: 'stock_movements.edit', params: { id: movement.id } }"
                    class="p-2 rounded text-white hover:text-amber-300 hover:bg-white/10 transition-colors"
                    title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </RouterLink>

                <button @click.prevent="destroyMovement(movement)"
                    class="p-2 rounded text-white hover:bg-red-500/80 transition-colors" title="Delete">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="p-4">

            <div class="mb-5">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">MOVEMENT INFORMATION</h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Reference</p>
                        <p class="font-medium text-slate-900">{{ movement.reference_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Type</p>
                        <span class="inline-flex items-center text-sm font-semibold px-2 uppercase tracking-wider"
                            :class="typeClass(movement.type)">
                            {{ typeLabels[movement.type] ?? movement.type }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Partner</p>
                        <p class="font-medium text-slate-900">{{ movement.partner?.name ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Created by</p>
                        <p class="font-medium text-slate-900">{{ movement.user?.name ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Source warehouse</p>
                        <p class="font-medium text-slate-900">{{ movement.source_warehouse?.name ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Target warehouse</p>
                        <p class="font-medium text-slate-900">{{ movement.target_warehouse?.name ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Total</p>
                        <p class="font-medium text-slate-900">{{ movement.total }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Created at</p>
                        <p class="font-medium text-slate-900">{{ movement.created_at ?? '–' }}</p>
                    </div>
                </div>
            </div>

            <hr class="border-slate-200 my-4" />

            <div class="mb-5">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">MOVEMENT ITEMS</h3>

                <div class="border border-slate-200 rounded-md overflow-hidden">
                    <table class="w-full table-auto">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="text-left ps-3 py-2 text-xs font-semibold text-slate-500 uppercase">Product
                                </th>
                                <th class="text-left px-2 py-2 text-xs font-semibold text-slate-500 uppercase">Qty</th>
                                <th class="text-left px-2 py-2 text-xs font-semibold text-slate-500 uppercase">Unit
                                    price</th>
                                <th class="text-left px-2 py-2 text-xs font-semibold text-slate-500 uppercase">Line
                                    total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in movement.items" :key="item.id"
                                class="border-b border-slate-100 last:border-b-0">
                                <td class="ps-3 py-2 text-sm">{{ item.product?.name }}</td>
                                <td class="px-2 py-2 text-sm">{{ item.quantity }}</td>
                                <td class="px-2 py-2 text-sm">{{ item.unit_price }}</td>
                                <td class="px-2 py-2 text-sm font-medium">{{ item.line_total }}</td>
                            </tr>
                            <tr v-if="!movement.items?.length">
                                <td colspan="4" class="text-center py-3 text-slate-400 text-sm">No items.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <template v-if="movement.notes">
                <hr class="border-slate-200 my-4" />
                <div>
                    <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">NOTES</h3>
                    <p class="text-slate-800">{{ movement.notes }}</p>
                </div>
            </template>

        </div>
    </div>
</template>