<script setup>
import { ref } from 'vue'

const emit = defineEmits(['filter'])

const filters = ref({
    name: '',
    unit_price: '',
    is_active: '',
    min_stock: ''
})

function submitFilter() {
    const params = {}

    if (filters.value.sku) {
        params.sku = filters.value.sku
    }

    if (filters.value.name) {
        params.name = filters.value.name
    }

    if (filters.value.unit_price !== '') {
        params.unit_price = filters.value.unit_price
    }

    if (filters.value.is_active !== '') {
        params.is_active = filters.value.is_active
    }

    if (filters.value.min_stock !== '') {
        params.min_stock = filters.value.min_stock
    }

    emit('filter', params)
}

function clearFilter() {
    filters.value = {
        sku: '',
        name: '',
        unit_price: '',
        is_active: '',
        min_stock: ''
    }

    emit('filter', {})
}
</script>

<template>
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6">
    <h2 class="text-lg text-center bg-sky-700 text-white font-medium py-3 tracking-wide">
        Product Filters
    </h2>

    <FormKit
        type="form"
        :actions="false"
        @submit="submitFilter"
    >
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-5">
            <FormKit
                v-model="filters.sku"
                type="text"
                name="sku"
                label="SKU"
                placeholder="CTU-QXG-54889"
                validation="length:3,13"
                :classes="{
                }"
            />
            <FormKit
                v-model="filters.name"
                type="text"
                name="name"
                label="Product name"
                placeholder="Search by name..."
                validation="length:3,254"
                :classes="{
                }"
            />
            <FormKit
                v-model="filters.unit_price"
                type="number"
                name="unit_price"
                label="Unit price"
                step="0.01"
                value="1"
                validation="between:0,99999999.99"
                :classes="{
                }"
            />
            <FormKit
                v-model="filters.min_stock"
                type="number"
                name="min_stock"
                label="Minimum stock"
                value="1"
                validation="min:0"
                :classes="{
                }"
            />
            <FormKit
                type="select"
                v-model="filters.is_active"
                name="is_active"
                label="Status"
                :options="[
                        { label: 'Active', value: true },
                        { label: 'Inactive', value: false }
                    ]"
                    :classes="{
                    }"
                />
        </div>
        <div class="flex items-center justify-start gap-3 bg-slate-50 px-5 py-3 border-t border-slate-100">
                        <button
                type="submit"
                class="px-5 py-2 text-sm font-medium text-white bg-sky-700 rounded-lg hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 shadow-sm transition-colors"
            >
                Filter
            </button>
            <button
                type="button"
                class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 transition-colors"
                @click="clearFilter"
            >
                Clear filters
            </button>
        </div>
    </FormKit>
</div>

</template>