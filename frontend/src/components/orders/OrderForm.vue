<script setup>
import { reactive, ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useOrderStore } from '@stores/OrderStore.mjs'
import { useOrderItemStore } from '@stores/OrderItemStore.mjs'
import { useProductStore } from '@stores/ProductStore.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'

const props = defineProps({
    order: Object,
    shippingDetails: Object,
    isEdit: Boolean
})

const authStore = useAuthStore()
const isAdmin = computed(() => authStore.user?.role === 'admin')
const isManager = computed(() => authStore.user?.role === 'manager')
const isWarehouseManager = computed(() => authStore.user?.role === 'warehouse_manager')
const emit = defineEmits(['submit', 'ready'])
const router = useRouter()
const orderStore = useOrderStore()
const orderItemStore = useOrderItemStore()
const productStore = useProductStore()
const editingItemId = ref(null)
const editingOriginalQuantity = ref(null)
const partners = ref([])
const errorMessage = ref('')
const deliveryMethod = ref(props.shippingDetails?.delivery_method ?? 'HOME_DELIVERY')

const items = reactive([...(props.order?.items ?? [])])
const newItem = reactive({ product_id: '', quantity: 1 })

const pickupMethods = ['GLS_BOX', 'FOXPOST_BOX', 'PACKETA_ZBOX', 'PACKETA_PICKUP_POINT']
const isPickupPoint = computed(() => pickupMethods.includes(deliveryMethod.value))
const canDeleteOrder = computed(() => props.isEdit && props.order?.status === 'pending' && isAdmin.value)


const isPendingOrNew = computed(() => !props.isEdit || props.order?.status === 'pending')

const canAddItems = computed(() => isPendingOrNew.value && (isAdmin.value || isManager.value))
const canEditItemQuantity = computed(() => isPendingOrNew.value && (isAdmin.value || isManager.value || isWarehouseManager.value))
const canDeleteItem = computed(() => isPendingOrNew.value && isAdmin.value)

const deliveryMethodOptions = [
    { label: 'GLS Box', value: 'GLS_BOX' },
    { label: 'Foxpost Box', value: 'FOXPOST_BOX' },
    { label: 'Packeta Z-Box', value: 'PACKETA_ZBOX' },
    { label: 'Packeta Pickup Point', value: 'PACKETA_PICKUP_POINT' },
    { label: 'Home delivery', value: 'HOME_DELIVERY' },
]

const statusTransitions = {
    pending: ['pending', 'confirmed', 'cancelled'],
    confirmed: ['confirmed', 'picking', 'cancelled'],
    picking: ['picking', 'confirmed', 'done'],
    done: ['done'],
    cancelled: ['cancelled'],
}

const statusOptions = computed(() => {
    const current = props.order?.status ?? 'pending'
    const allowed = statusTransitions[current] ?? [current]
    return allowed.map(s => ({ label: s, value: s }))
})

const isStatusLocked = computed(() => ['done', 'cancelled'].includes(props.order?.status))

function formatDateForInput(dateStr) {
    if (!dateStr) return ''
    return dateStr.replaceAll('.', '-')
}

const formValue = {
    order: {
        partner_id: props.order?.partner?.id ?? '',
        expected_date: formatDateForInput(props.order?.expected_date),
        status: props.order?.status ?? 'pending',
        notes: props.order?.notes ?? '',
    },
    shipping: {
        delivery_method: props.shippingDetails?.delivery_method ?? 'HOME_DELIVERY',
        pickup_point_code: props.shippingDetails?.pickup_point_code ?? '',
        name: props.shippingDetails?.name ?? '',
        phone: props.shippingDetails?.phone ?? '',
        email: props.shippingDetails?.email ?? '',
        country: props.shippingDetails?.country ?? '',
        postcode: props.shippingDetails?.postcode ?? '',
        city: props.shippingDetails?.city ?? '',
        street: props.shippingDetails?.street ?? '',
        house_number: props.shippingDetails?.house_number ?? '',
    }
}

const partnerOptions = computed(() =>
    partners.value.map(p => ({ label: p.name, value: p.id }))
)

onMounted(async () => {
    partners.value = await orderStore.getOrderPartners()

    emit('ready')
})

function startEditItem(item) {
    editingOriginalQuantity.value = item.quantity
    editingItemId.value = item.id
}

function handleSubmit(data) {
    errorMessage.value = ''

    if (items.length === 0) {
        errorMessage.value = 'You must add at least one item to the order.'
        return
    }

    if (isStatusLocked.value) {
        delete data.order.status
    }

    emit('submit', {
        order: data.order,
        shipping: data.shipping,
        items: items,
    })
}

async function addItem() {
    if (!newItem.product_id) {
        errorMessage.value = 'Válasszon terméket.'
        return
    }
    if (!newItem.quantity || newItem.quantity < 1) {
        errorMessage.value = 'Please enter a valid quantity.'
        return
    }

    const product = productStore.products.find(p => p.id === newItem.product_id)

    if (product.available_quantity == null) {
        errorMessage.value = 'No stock data available for this product.'
        return
    }

    const alreadyInCart = items
        .filter(i => i.product_id === newItem.product_id)
        .reduce((sum, i) => sum + i.quantity, 0)

    const remainingAvailable = product.available_quantity - alreadyInCart

    if (newItem.quantity > remainingAvailable) {
        if (remainingAvailable <= 0) {
            errorMessage.value = `No stock available for "${product.name}".`
        } else {
            errorMessage.value = `Insufficient stock for "${product.name}" (available: ${remainingAvailable} db).`
        }
        return
    }

    errorMessage.value = ''

    try {
        if (!props.isEdit) {
            items.push({
                id: 'new-' + Date.now(),
                product_id: newItem.product_id,
                product: { name: product.name },
                quantity: newItem.quantity,
                unit_price: product.unit_price,
                line_total: (newItem.quantity * Number(product.unit_price)).toFixed(2),
            })
        } else {
            const created = await orderItemStore.createOrderItem({
                order_id: props.order.id,
                product_id: newItem.product_id,
                quantity: newItem.quantity,
            })
            items.push(created)
        }
        newItem.product_id = ''
        newItem.quantity = 1
    } catch (error) {
        errorMessage.value = error?.response?.data?.message ?? 'Failed to add item.'
    }
}

async function saveItemQuantity(item) {
    errorMessage.value = ''
    try {
        if (props.isEdit) {
            const updated = await orderItemStore.updateOrderItem(item.id, {
                quantity: item.quantity,
            })
            Object.assign(item, updated)
        } else {
            item.line_total = (item.quantity * Number(item.unit_price)).toFixed(2)
        }
        editingItemId.value = null
    } catch (error) {
        item.quantity = editingOriginalQuantity.value
        errorMessage.value = error?.response?.data?.message ?? 'Failed to update quantity.'
    }
}

function formatPrice(total) {
    return Number(total ?? 0).toLocaleString('hu-HU', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }) + ' €';
}

function discardOrder() {
    if (!confirm('Are you sure you want to discard this order? All entered data will be lost.')) return
    router.push({ name: 'orders.index' })
}

async function destroyOrder() {
    if (!confirm(`Are you sure you want to delete order "ORD-${props.order.id}"?`)) return

    errorMessage.value = ''
    try {
        await orderStore.deleteOrder(props.order.id)
        router.push({ name: 'orders.index' })
    } catch (error) {
        errorMessage.value = error?.response?.data?.message ?? 'The order cannot be deleted.'
    }
}

async function removeItem(item) {
    if (!confirm(`Are you sure you want to remove "${item.product?.name}"?`)) return

    if (props.isEdit) {
        await orderItemStore.deleteOrderItem(item.id)
    }

    const index = items.findIndex(i => i.id === item.id)
    items.splice(index, 1)

    if (props.isEdit && items.length === 0) {
        alert('By deleting the last item, the order has also been deleted.')
        router.push({ name: 'orders.index' })
    }
}
</script>

<template>
    <FormKit type="form" :actions="false" :value="formValue" @submit="handleSubmit">
        <div class="border border-slate-200 rounded-md bg-white shadow-sm text-sm text-slate-700 overflow-hidden">

            <div class="bg-sky-700 px-4 py-2 flex items-center justify-between border-b border-sky-800 text-white">
                <h2 class="text-base font-semibold">
                    {{ isEdit ? `Edit order ORD-${order.id}` : 'Create order' }}
                </h2>

                <div class="flex items-center gap-1">
                    <button type="button" @click="$router.back()"
                        class="p-1.5 rounded text-white hover:text-sky-100 hover:bg-white/10 transition-colors"
                        title="Back">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </button>

                    <button type="submit" class="p-1.5 rounded text-white hover:bg-green-600 transition-colors"
                        title="Save">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>

                    <button v-if="canDeleteOrder" type="button" @click="destroyOrder"
                        class="p-1.5 rounded text-white hover:bg-red-500/80 transition-colors" title="Delete order">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                    <button v-if="!isEdit" type="button" @click="discardOrder"
                        class="p-1.5 rounded text-white hover:bg-red-500/80 transition-colors" title="Discard">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            </div>
            <div v-if="errorMessage" class="mx-3 mt-3 p-2 bg-red-50 border border-red-200 text-red-700 rounded text-sm">
                {{ errorMessage }}
            </div>
            <div class="p-3">

                <FormKit type="group" name="order">
                    <div class="mb-3">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
                            ORDER INFORMATION
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-x-4 gap-y-1.5">
                            <div>
                                <label class="block text-xs text-slate-500 mb-0.5">Partner</label>
                                <FormKit type="select" name="partner_id" placeholder="Select a partner..."
                                    validation="required"
                                    :validation-messages="{ required: 'Selecting a partner is required.' }"
                                    :options="partnerOptions" :disabled="!isPendingOrNew" />
                            </div>

                            <div>
                                <label class="block text-xs text-slate-500 mb-0.5">Expected date</label>
                                <FormKit type="date" name="expected_date" validation="required"
                                    :validation-messages="{ required: 'Expected date is required.' }" />
                            </div>

                            <div v-if="isEdit">
                                <label class="block text-xs text-slate-500 mb-0.5">Status</label>
                                <FormKit type="select" name="status" :options="statusOptions"
                                    :disabled="isStatusLocked" />
                            </div>
                        </div>

                        <div class="mt-2">
                            <label class="block text-xs text-slate-500 mb-0.5">Notes</label>
                            <FormKit type="textarea" name="notes" validation="maxlength:1000"
                                :validation-messages="{ maxlength: 'The comment cannot exceed 1000 characters.' }" />
                        </div>
                    </div>
                </FormKit>

                <hr class="border-slate-200 my-2.5" />

                <FormKit type="group" name="shipping">
                    <div class="mb-3">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
                            SHIPPING
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-x-4 gap-y-1.5">
                            <div>
                                <label class="block text-xs text-slate-500 mb-0.5">Delivery method</label>
                                <FormKit type="select" name="delivery_method" v-model="deliveryMethod"
                                    validation="required" :options="deliveryMethodOptions" />
                            </div>

                            <div v-if="isPickupPoint">
                                <label class="block text-xs text-slate-500 mb-0.5">Pickup point code</label>
                                <FormKit type="text" name="pickup_point_code" validation="required|maxlength:50"
                                    :validation-messages="{ required: 'Pickup point code is required.' }" />
                            </div>

                            <div>
                                <label class="block text-xs text-slate-500 mb-0.5">Name</label>
                                <FormKit type="text" name="name" validation="required|maxlength:100" />
                            </div>

                            <div>
                                <label class="block text-xs text-slate-500 mb-0.5">Phone</label>
                                <FormKit type="text" name="phone"
                                    :validation="[['required'], ['matches', /^\+\d{2,3}(?:-\d{1,6}){2,4}$/]]"
                                    :validation-messages="{ matches: 'Invalid phone number format (e.g., +36-20-123-4567).' }" />
                            </div>

                            <div>
                                <label class="block text-xs text-slate-500 mb-0.5">Email</label>
                                <FormKit type="email" name="email" validation="required|email|maxlength:100" />
                            </div>

                            <template v-if="!isPickupPoint">
                                <div>
                                    <label class="block text-xs text-slate-500 mb-0.5">Country</label>
                                    <FormKit type="text" name="country" validation="required|maxlength:50" />
                                </div>
                                <div>
                                    <label class="block text-xs text-slate-500 mb-0.5">Postcode</label>
                                    <FormKit type="text" name="postcode" validation="required|maxlength:10" />
                                </div>
                                <div>
                                    <label class="block text-xs text-slate-500 mb-0.5">City</label>
                                    <FormKit type="text" name="city" validation="required|maxlength:60" />
                                </div>
                                <div>
                                    <label class="block text-xs text-slate-500 mb-0.5">Street</label>
                                    <FormKit type="text" name="street" validation="required|maxlength:100" />
                                </div>
                                <div>
                                    <label class="block text-xs text-slate-500 mb-0.5">House number</label>
                                    <FormKit type="text" name="house_number" validation="required|maxlength:20" />
                                </div>
                            </template>
                        </div>
                    </div>
                </FormKit>


                <hr class="border-slate-200 my-2.5" />

                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
                        ORDER ITEMS
                    </h3>

                    <div class="border border-slate-200 rounded-md overflow-hidden">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200">
                                    <th class="text-left ps-3 py-2 text-xs font-semibold text-slate-500 uppercase">
                                        Product</th>
                                    <th class="text-right px-2 py-2 text-xs ont-semibold text-slate-500 uppercase">
                                        Qty</th>
                                    <th class="text-right px-2 py-2 text-xs font-semibold text-slate-500 uppercase">
                                        Unit price</th>
                                    <th class="text-right px-2 py-2 text-xs font-semibold text-slate-500 uppercase">
                                        Line total</th>
                                    <th v-if="canEditItemQuantity || canDeleteItem" class="px-2 py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in items" :key="item.id"
                                    class="border-b border-slate-100 last:border-b-0">
                                    <td class="ps-3 py-2 text-sm">{{ item.product?.name }}</td>

                                    <td class="px-2 py-2 text-sm text-right">
                                        <input v-if="editingItemId === item.id" type="number" min="1"
                                            v-model.number="item.quantity"
                                            class="w-20 border border-slate-200 rounded px-2 py-1 text-sm" />
                                        <span v-else>{{ item.quantity }}</span>
                                    </td>

                                    <td class="px-2 py-2 text-sm text-right">{{ formatPrice(item.unit_price) }}</td>
                                    <td class="px-2 py-2 text-sm font-medium text-right">{{ formatPrice(item.line_total)
                                        }}</td>

                                    <td v-if="canEditItemQuantity || canDeleteItem" class="px-2 py-2">
                                        <div class="flex items-center gap-1">
                                            <button v-if="editingItemId === item.id" type="button"
                                                @click="saveItemQuantity(item)"
                                                class="p-1.5 rounded text-green-600 hover:bg-slate-100 transition-colors"
                                                title="Save">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                            <button v-else-if="canEditItemQuantity" type="button"
                                                @click="startEditItem(item)"
                                                class="p-1.5 rounded text-slate-400 hover:text-amber-600 hover:bg-slate-100 transition-colors"
                                                title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                </svg>
                                            </button>
                                            <button v-if="canDeleteItem" type="button" @click="removeItem(item)"
                                                class="p-1.5 rounded text-slate-400 hover:text-red-500 hover:bg-slate-100 transition-colors"
                                                title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!items.length">
                                    <td colspan="5" class="text-center py-3 text-slate-400 text-sm">No items yet.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="canAddItems" class="flex items-end gap-2 mt-2">
                        <div class="flex-1">
                            <label class="block text-xs text-slate-500 mb-0.5">Product</label>
                            <select v-model="newItem.product_id"
                                class="w-full border border-slate-200 rounded px-2 py-1.5 text-sm">
                                <option value="" disabled>Select product</option>
                                <option v-for="p in productStore.products" :key="p.id" :value="p.id">{{ p.name }}
                                </option>
                            </select>
                        </div>
                        <div class="w-24">
                            <label class="block text-xs text-slate-500 mb-0.5">Qty</label>
                            <input type="number" min="1" v-model.number="newItem.quantity"
                                class="w-full border border-slate-200 rounded px-2 py-1.5 text-sm" />
                        </div>
                        <button type="button" @click="addItem"
                            class="px-3 py-1.5 rounded bg-sky-700 text-white text-sm hover:bg-sky-800 transition-colors">
                            Add
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </FormKit>
</template>