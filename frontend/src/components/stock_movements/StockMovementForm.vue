<script setup>
import { reactive, ref, computed, onMounted } from 'vue'
import { api } from '@utils/http.mjs'
import { usePartnerStore } from '@stores/PartnerStore.mjs'
import { useProductStore } from '@stores/ProductStore.mjs'
import { useStockMovementItemStore } from '@stores/StockMovementItemStore.mjs'

const props = defineProps({
    movement: Object
})

const emit = defineEmits(['submit'])
const partnerStore = usePartnerStore()
const productStore = useProductStore()
const itemStore = useStockMovementItemStore()
const partners = ref([])
const warehouses = ref([])
const type = ref(props.movement?.type ?? 'inbound')
const editingItemId = ref(null)

const items = reactive([...(props.movement?.items ?? [])])
const newItem = reactive({ product_id: '', quantity: 1 })

const typeOptions = [
    { label: 'Inbound', value: 'inbound' },
    { label: 'Outbound', value: 'outbound' },
    { label: 'Transfer', value: 'transfer' },
    { label: 'Return', value: 'return' },
]

const needsPartner = computed(() => type.value !== 'transfer')
const needsSource = computed(() => ['outbound', 'transfer'].includes(type.value))
const needsTarget = computed(() => ['inbound', 'transfer', 'return'].includes(type.value))

const partnerOptions = computed(() =>
    partners.value.map(p => ({ label: p.name, value: p.id }))
)

const warehouseOptions = computed(() =>
    warehouses.value.map(w => ({ label: w.name, value: w.id }))
)

const formValue = {
    reference_number: props.movement?.reference_number ?? '',
    type: props.movement?.type ?? 'inbound',
    partner_id: props.movement?.partner?.id ?? '',
    source_warehouse_id: props.movement?.source_warehouse?.id ?? '',
    target_warehouse_id: props.movement?.target_warehouse?.id ?? '',
    notes: props.movement?.notes ?? '',
}

onMounted(async () => {
    await partnerStore.getPartners()
    partners.value = partnerStore.partners

    try {
        const warehouseRes = await api.get('warehouses')
        warehouses.value = warehouseRes.data.data
    } catch (error) {
        console.error("Error loading warehouses:", error)
    }

    await productStore.productsget()
})

function handleSubmit(data) {
    if (data.source_warehouse_id && data.target_warehouse_id && data.source_warehouse_id === data.target_warehouse_id) {
        alert('The source and destination warehouses cannot be the same.')
        return
    }

    emit('submit', { movement: data, items: items })
}

async function addItem() {
    if (!newItem.product_id || !newItem.quantity) return

    const product = productStore.products.find(p => p.id === newItem.product_id)

    try {
        const created = await itemStore.createStockMovementsItem({
            stock_movement_id: props.movement.id,
            product_id: newItem.product_id,
            quantity: newItem.quantity,
            unit_price: product.unit_price,
        })
        items.push(created)

        newItem.product_id = ''
        newItem.quantity = 1
    } catch (error) {
        alert(error?.response?.data?.message ?? 'Failed to add the item.')
    }
}

async function saveItemQuantity(item) {
    try {
        const updated = await itemStore.updateStockMovementsItem(item.id, { quantity: item.quantity })
        Object.assign(item, updated)
        editingItemId.value = null
    } catch (error) {
        alert(error?.response?.data?.message ?? 'Failed to update the quantity.')
    }
}

async function removeItem(item) {
    if (!confirm(`Are you sure you want to remove "${item.product?.name}"?`)) return

    try {
        await itemStore.deleteStockMovementsItem(item.id)
        const index = items.findIndex(i => i.id === item.id)
        items.splice(index, 1)
    } catch (error) {
        alert(error?.response?.data?.message ?? 'Failed to delete the item.')
    }
}
</script>

<template>
    <FormKit type="form" :actions="false" :value="formValue" @submit="handleSubmit">
        <div class="border border-slate-200 rounded-md bg-white shadow-sm text-sm text-slate-700 overflow-hidden">

            <div class="bg-sky-700 px-4 py-2 flex items-center justify-between border-b border-sky-800 text-white">
                <h2 class="text-base font-semibold">
                    Edit {{ movement.reference_number }}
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
                </div>
            </div>

            <div class="p-3">

                <div class="mb-3">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
                        MOVEMENT INFORMATION
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-x-4 gap-y-1.5">
                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">Reference number</label>
                            <FormKit type="text" name="reference_number" validation="required|maxlength:30"
                                :validation-messages="{
                                    required: 'Reference number is required.',
                                    maxlength: 'The reference number cannot exceed 30 characters.'
                                }" />
                        </div>

                        <div>
                            <label class="block text-xs text-slate-500 mb-0.5">Type</label>
                            <FormKit type="select" name="type" v-model="type" validation="required"
                                :options="typeOptions" />
                        </div>

                        <div v-if="needsPartner">
                            <label class="block text-xs text-slate-500 mb-0.5">Partner</label>
                            <FormKit type="select" name="partner_id" placeholder="Please select a partner..."
                                validation="required"
                                :validation-messages="{ required: 'Selecting a partner is required.' }"
                                :options="partnerOptions" />
                        </div>

                        <div v-if="needsSource">
                            <label class="block text-xs text-slate-500 mb-0.5">Source warehouse</label>
                            <FormKit type="select" name="source_warehouse_id" placeholder="Please select a warehouse..."
                                validation="required"
                                :validation-messages="{ required: 'Selecting a source warehouse is required.' }"
                                :options="warehouseOptions" />
                        </div>

                        <div v-if="needsTarget">
                            <label class="block text-xs text-slate-500 mb-0.5">Target warehouse</label>
                            <FormKit type="select" name="target_warehouse_id" placeholder="Please select a warehouse..."
                                validation="required"
                                :validation-messages="{ required: 'Selecting a destination warehouse is required.' }"
                                :options="warehouseOptions" />
                        </div>
                    </div>

                    <div class="mt-2">
                        <label class="block text-xs text-slate-500 mb-0.5">Notes</label>
                        <FormKit type="textarea" name="notes" validation="maxlength:1000"
                            :validation-messages="{ maxlength: 'The comment cannot exceed 1000 characters.' }" />
                    </div>
                </div>

                <hr class="border-slate-200 my-2.5" />

                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
                        MOVEMENT ITEMS
                    </h3>

                    <div class="border border-slate-200 rounded-md overflow-hidden">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200">
                                    <th class="text-left ps-3 py-2 text-xs font-semibold text-slate-500 uppercase">
                                        Product</th>
                                    <th class="text-left px-2 py-2 text-xs font-semibold text-slate-500 uppercase">Qty
                                    </th>
                                    <th class="text-left px-2 py-2 text-xs font-semibold text-slate-500 uppercase">Unit
                                        price</th>
                                    <th class="text-left px-2 py-2 text-xs font-semibold text-slate-500 uppercase">Line
                                        total</th>
                                    <th class="px-2 py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in items" :key="item.id"
                                    class="border-b border-slate-100 last:border-b-0">
                                    <td class="ps-3 py-2 text-sm">{{ item.product?.name }}</td>

                                    <td class="px-2 py-2 text-sm">
                                        <input v-if="editingItemId === item.id" type="number" min="1"
                                            v-model.number="item.quantity"
                                            class="w-20 border border-slate-200 rounded px-2 py-1 text-sm" />
                                        <span v-else>{{ item.quantity }}</span>
                                    </td>

                                    <td class="px-2 py-2 text-sm">{{ item.unit_price }}</td>
                                    <td class="px-2 py-2 text-sm font-medium">{{ item.line_total }}</td>

                                    <td class="px-2 py-2">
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
                                            <button v-else type="button" @click="editingItemId = item.id"
                                                class="p-1.5 rounded text-slate-400 hover:text-amber-600 hover:bg-slate-100 transition-colors"
                                                title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                </svg>
                                            </button>

                                            <button type="button" @click="removeItem(item)"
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

                    <div class="flex items-end gap-2 mt-2">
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