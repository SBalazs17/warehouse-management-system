<script setup>
defineProps({
    id: Number,
    name: String,
    message: String,
    is_resolved: Boolean,
    product: Object,
    warehouse: Object,
    deleteStockAler: Function,
    stockAlertId: Number,
    user1: Boolean,
    user2: Boolean
})
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const isStockAlertShow = computed(() => route.name === 'stock_alerts.show');
const isStockAlertEdit = computed(() => route.name === 'stock_alerts.edit');
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white h-full shadow-sm text-sm text-slate-700 overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 flex items-center justify-between border-b border-sky-800 text-white">
            <h2 class="text-base font-semibold text-white">Stock alert details</h2>

            <div class="flex items-center gap-1">

                <RouterLink :to="{ name: 'stock_alerts.index' }"
                    class="p-2 rounded text-white hover:text-sky-100 hover:bg-white/10 transition-colors" title="Back">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </RouterLink>

                <RouterLink v-if="!isStockAlertEdit && user2" :to="{ name: 'stock_alerts.edit', params: { id: id } }"
                    class="p-2 rounded text-white hover:text-amber-300 hover:bg-white/10 transition-colors"
                    title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </RouterLink>

                <RouterLink
                  v-if="!isStockAlertShow"
                  :to="`/stock_alerts/${id}`"
                  class="rounded p-2 text-white-500 transition-colors hover:bg-slate-100 hover:text-sky-600"
                  title="View"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </RouterLink>

                <button v-if="user1" @click.prevent="deleteStockAler(id)"
                    class="p-2 rounded text-white hover:text-white hover:bg-red-500/80 transition-colors"
                    title="Delete">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>

            </div>
        </div>
        <div class="p-4">
            <div class="mb-5">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">STOCK ALERT INFORMATION</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Stock alert name</p>
                        <p class="font-medium text-slate-900">{{ name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Message</p>
                        <p class="font-medium text-slate-900">{{ message }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Status</p>
                        <div>
                            <span class="inline-flex items-center rounded-full text-sm font-medium"
                                :class="is_resolved ? 'text-green-700 font-semibold' : 'text-red-700 font-semibold'">
                                {{ is_resolved ? 'Resolved' : 'Unresolved' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-slate-200 my-4"/>

            <div>
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">STOCK ALERT INFORMATION</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Product name</p>
                        <p class="font-medium text-slate-900">{{ product.name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Warehouse name</p>
                        <p class="font-medium text-slate-900">{{ warehouse.name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>