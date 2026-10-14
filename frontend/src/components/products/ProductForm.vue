<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';


defineProps({
    categories: Object,
    add: Function,
    errorStore: Object,
})
const route = useRoute()
const isEdit = computed(() => route.name === 'products.edit');
</script>
<template>
    <div class="w-full bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-6 text-sm">
    <div class="bg-[#026aa7] text-white px-6 py-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold tracking-wide">
            {{ isEdit ? 'Edit product' : 'Create product' }}
        </h2>
        <div class="flex items-center gap-4">
            <button 
                type="button" 
                class="hover:opacity-80 transition-opacity"
                @click="$router?.back()"
            >
                <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </button>
            <button 
                type="submit" 
                form="product-form"
                class="hover:opacity-80 transition-opacity"
            >
                <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </button>
        </div>
    </div>
    <FormKit
        type="form"
        id="product-form"
        :actions="false"
        @submit="add"
    >
        <div class="p-6 space-y-6">
            <div>
                <h3 class="text-[11px] font-bold text-slate-400 tracking-wider uppercase mb-3 border-b border-slate-100 pb-1">
                    Product Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <FormKit
                        type="text"
                        name="sku"
                        label="SKU"
                        validation="required|length:8,13"
                        :errors="errorStore.validationErrors.sku"
                        :classes="{}"
                    />
                    <FormKit
                        type="text"
                        name="ean"
                        label="EAN"
                        validation="required|length:13"
                        :errors="errorStore.validationErrors.ean"
                        :classes="{}"
                    />
                    <div class="md:col-span-2">
                        <FormKit
                            type="text"
                            name="name"
                            label="Name"
                            validation="required|length:3,254"
                            :errors="errorStore.validationErrors.name"
                            :classes="{}"
                        />
                    </div>
                    <FormKit
                        type="select"
                        name="category_id"
                        label="Category"
                        :options="categories.map(category => ({ label: category.name, value: category.id }))"
                        validation="required"
                        :errors="errorStore.validationErrors.category_id"
                        :classes="{}"
                    />
                    <FormKit
                        type="select"
                        name="is_active"
                        label="Status"
                        :options="[
                            { label: 'Active', value: true },
                            { label: 'Inactive', value: false }
                        ]"
                        validation="required"
                        :errors="errorStore.validationErrors.is_active"
                        :classes="{}"
                    />
                </div>
            </div>
            <div>
                <h3 class="text-[11px] font-bold text-slate-400 tracking-wider uppercase mb-3 border-b border-slate-100 pb-1">
                    Inventory & Pricing
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <FormKit
                        type="number"
                        name="unit_price"
                        label="Unit price"
                        step="0.01"
                        validation="required|between:0,99999999.99"
                        :errors="errorStore.validationErrors.unit_price"
                        :classes="{}"
                    />
                    <FormKit
                        type="text"
                        name="unit"
                        label="Unit"
                        validation="required|length:1,5"
                        :errors="errorStore.validationErrors.unit"
                        :classes="{}"
                    />
                    <div class="md:col-span-2">
                        <FormKit
                            type="number"
                            name="min_stock"
                            label="Minimum stock"
                            validation="required|min:0"
                            :errors="errorStore.validationErrors.min_stock"
                            :classes="{}"
                        />
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-[11px] font-bold text-slate-400 tracking-wider uppercase mb-3 border-b border-slate-100 pb-1">
                    Additional Details
                </h3>
                <FormKit
                    type="textarea"
                    name="description"
                    label="Description"
                    rows="3"
                    validation="length:10,5000"
                    :errors="errorStore.validationErrors.description"
                    :classes="{}"
                />
            </div>

        </div>
    </FormKit>
</div>
</template>