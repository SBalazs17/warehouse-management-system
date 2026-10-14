<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useOrderStore } from '@stores/OrderStore.mjs';

const props = defineProps({
    order: Object,
    shippingDetails: Object
})

const orderStore = useOrderStore()
const router = useRouter()
const errorMessage = ref('')

const isPickupPoint = computed(() => {
    return props.shippingDetails?.delivery_method
        && props.shippingDetails.delivery_method !== 'HOME_DELIVERY'
})

const deliveryMethodLabels = {
    GLS_BOX: 'GLS Box',
    FOXPOST_BOX: 'Foxpost Box',
    PACKETA_ZBOX: 'Packeta Z-Box',
    PACKETA_PICKUP_POINT: 'Packeta Pickup Point',
    HOME_DELIVERY: 'Home delivery',
}

function getStatusClass(status) {
    switch (status) {
        case 'pending':
            return 'text-amber-800'
        case 'confirmed':
            return 'text-blue-800'
        case 'picking':
            return 'text-purple-800'
        case 'done':
            return 'text-green-800'
        case 'cancelled':
            return 'text-yellow-800'
        default:
            return 'text-slate-800'
    }
}

function formatPrice(total) {
    return Number(total ?? 0).toFixed(2) + ' €'
}

async function destroyOrder(order) {
    if (!confirm(`Are you sure you want to delete order "ORD-${order.id}"?`)) return

    errorMessage.value = ''
    try {
        await orderStore.deleteOrder(order.id)
        router.push({ name: 'orders.index' })
    } catch (error) {
        errorMessage.value = error?.response?.data?.message ?? 'The order cannot be canceled.'
    }
}
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white shadow-sm text-sm text-slate-700 overflow-hidden">

        <div class="bg-sky-700 px-4 py-3 flex items-center justify-between border-b border-sky-800 text-white">
            <h2 class="text-base font-semibold text-white">Order ORD-{{ order.id }}</h2>

            <div class="flex items-center gap-1">
                <RouterLink :to="{ name: 'orders.index' }"
                    class="p-2 rounded text-white hover:text-sky-100 hover:bg-white/10 transition-colors" title="Back">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </RouterLink>

                <RouterLink :to="{ name: 'orders.edit', params: { id: order.id } }"
                    class="p-2 rounded text-white hover:text-amber-300 hover:bg-white/10 transition-colors"
                    title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </RouterLink>

                <button @click.prevent="destroyOrder(order)"
                    class="p-2 rounded text-white hover:text-white hover:bg-red-500/80 transition-colors"
                    title="Delete">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        </div>
        <div v-if="errorMessage" class="mx-4 mt-3 p-3 bg-red-50 border border-red-200 text-red-700 rounded text-sm">
            {{ errorMessage }}
        </div>
        <div class="p-4">

            <div class="mb-5">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">ORDER INFORMATION</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Partner</p>
                        <p class="font-medium text-slate-900">{{ order.partner?.name ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Expected date</p>
                        <p class="font-medium text-slate-900">{{ order.expected_date ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Status</p>
                        <span class="inline-flex items-center text-xs font-bold uppercase"
                            :class="getStatusClass(order.status)">
                            {{ order.status === 'done' ? 'Completed' : order.status }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Created by</p>
                        <p class="font-medium text-slate-900">{{ order.user?.name ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Created at</p>
                        <p class="font-medium text-slate-900">{{ order.created_at ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Updated at</p>
                        <p class="font-medium text-slate-900">{{ order.updated_at ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Type</p>
                        <p class="font-medium text-slate-900">{{ order.partner.type ?? '–' }}</p>
                    </div>
                </div>
            </div>

            <hr class="border-slate-200 my-4" />

            <div class="mb-5" v-if="shippingDetails?.id">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">SHIPPING</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Delivery method</p>
                        <p class="font-medium text-slate-900">
                            {{ deliveryMethodLabels[shippingDetails.delivery_method] ?? shippingDetails.delivery_method
                            }}
                        </p>
                    </div>
                    <div v-if="isPickupPoint">
                        <p class="text-sm text-slate-500">Pickup point code</p>
                        <p class="font-medium text-slate-900">{{ shippingDetails.pickup_point_code ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Name</p>
                        <p class="font-medium text-slate-900">{{ shippingDetails.name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Phone</p>
                        <p class="font-medium text-slate-900">{{ shippingDetails.phone }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Email</p>
                        <p class="font-medium text-slate-900">{{ shippingDetails.email }}</p>
                    </div>

                    <template v-if="!isPickupPoint">
                        <div>
                            <p class="text-sm text-slate-500">Country</p>
                            <p class="font-medium text-slate-900">{{ shippingDetails.country ?? '–' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Postcode</p>
                            <p class="font-medium text-slate-900">{{ shippingDetails.postcode ?? '–' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">City</p>
                            <p class="font-medium text-slate-900">{{ shippingDetails.city ?? '–' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Address</p>
                            <p class="font-medium text-slate-900">
                                {{ shippingDetails.street }} {{ shippingDetails.house_number }}
                            </p>
                        </div>
                    </template>
                </div>
            </div>

            <div class="mb-5 text-slate-400 text-sm" v-else>
                No shipping details added yet.
            </div>

            <hr class="border-slate-200 my-4" />

            <div class="mb-5">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">ORDER ITEMS</h3>
                <div class="border border-slate-200 rounded-md overflow-hidden">
                    <table class="w-full table-auto">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="text-left ps-3 py-2 text-xs font-semibold text-slate-500 uppercase">Product
                                </th>
                                <th class="text-right px-2 py-2 text-xs font-semibold text-slate-500 uppercase">Qty
                                </th>
                                <th class="text-right px-2 py-2 text-xs font-semibold text-slate-500 uppercase">Unit
                                    price</th>
                                <th class="text-right px-2 py-2 text-xs font-semibold text-slate-500 uppercase">Line
                                    total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in order.items" :key="item.id"
                                class="border-b border-slate-100 last:border-b-0">
                                <td class="ps-3 py-2 text-sm text-left">{{ item.product?.name }}</td>
                                <td class="px-2 py-2 text-sm text-right">{{ item.quantity }}</td>
                                <td class="px-2 py-2 text-sm text-right">{{ formatPrice(item.unit_price) }}</td>
                                <td class="px-2 py-2 text-sm text-right font-medium">{{ formatPrice(item.line_total) }}
                                </td>
                            </tr>
                            <tr v-if="!order.items?.length">
                                <td colspan="4" class="text-center py-3 text-slate-400 text-sm">No items.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <hr class="border-slate-200 my-4" v-if="order.notes" />

            <div v-if="order.notes">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">NOTES</h3>
                <p class="text-slate-800">{{ order.notes }}</p>
            </div>

        </div>
    </div>
</template>