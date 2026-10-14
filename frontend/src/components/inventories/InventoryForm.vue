<script setup>
import { computed, ref, watch } from 'vue';
import { useRoute } from 'vue-router';


const props =defineProps({
    products: Object,
    locations: Object,
    add: Function,
    errorStore: Object,
})
const route = useRoute()
const isEdit = computed(() => route.name === 'inventories.edit');
const selectedWarehouseId = ref(null)

const filteredLocations = computed(() => {
    if (!selectedWarehouseId.value) {
        return []
    }

    return props.locations.filter(
        location => Number(location.warehouse_id) === Number(selectedWarehouseId.value)
    )
})

watch(selectedWarehouseId, () => {
})
</script>
<template>
    <div class="w-full bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-6 text-sm">
    <div class="bg-[#026aa7] text-white px-6 py-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold tracking-wide">
            {{ isEdit ? 'Edit inventory' : 'Create inventory' }}
        </h2>
        <div class="flex items-center gap-4">
            <button 
                type="button" 
                class="hover:opacity-80 transition-opacity"
                @click="$router?.back()"
                title="Back"
            >
                <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </button>
            <button 
                type="submit" 
                form="stock-form"
                class="hover:opacity-80 transition-opacity"
                title="Save"
            >
                <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </button>
        </div>
    </div>
    <FormKit
        type="form"
        id="stock-form"
        :actions="false"
        @submit="add"
    >
        <div class="p-6 space-y-6">
            <div>
                <h3 class="text-[11px] font-bold text-slate-400 tracking-wider uppercase mb-3 border-b border-slate-100 pb-1">
                    Item Assignment
                </h3>
                <div class="grid grid-cols-1">
                    <FormKit
                        type="select"
                        name="product_id"
                        label="Product"
                        placeholder="Select a product"
                        :options="props.products.map(product => ({
                            label: product.name,
                            value: product.id
                        }))"
                        validation="required"
                        :errors="errorStore.validationErrors.product_id"
                        :classes="{}"
                    />
                </div>
            </div>
            <div>
                <h3 class="text-[11px] font-bold text-slate-400 tracking-wider uppercase mb-3 border-b border-slate-100 pb-1">
                    Storage Location
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <FormKit
                            type="select"
                            v-model="selectedWarehouseId"
                            name="warehouse_id"
                            label="Warehouse Name"
                            placeholder="Select warehouse"
                            :options="[
                            { label: 'Central Warehouse', value: 1},
                            { label: 'North Depot', value: 2 }
                            ]"
                            validation="required"
                            :errors="errorStore.validationErrors.warehouse_id"
                            :classes="{}"
                        />
                        <FormKit
                            type="select"
                            name="location_id"
                            label="Location"
                            placeholder="Select location code"
                            :options="filteredLocations.map(location => ({
                                label: location.code,
                                value: location.id
                            }))"
                            :disabled="!selectedWarehouseId"
                            validation="required"
                            :errors="errorStore.validationErrors.location_id"
                            :classes="{}"
                        />
                </div>
            </div>
            <div>
                <h3 class="text-[11px] font-bold text-slate-400 tracking-wider uppercase mb-3 border-b border-slate-100 pb-1">
                    Stock Quantities
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <FormKit
                        type="number"
                        name="quantity"
                        label="Quantity"
                        step="1"
                        validation="required|min:1"
                        :errors="errorStore.validationErrors.quantity"
                        :classes="{}"
                    />

                    <FormKit
                        type="number"
                        name="reserved_quantity"
                        label="Reserved Quantity"
                        step="1"
                        validation="required|min:0"
                        :errors="errorStore.validationErrors.reserved_quantity"
                        :classes="{}"
                    />
                </div>
            </div>
        </div>
    </FormKit>
</div>
</template>