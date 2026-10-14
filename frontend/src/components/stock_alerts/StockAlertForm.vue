<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router'

defineProps({
    products: Object,
    add: Function,
    errorStore: Object,
})
const route = useRoute()
const isEdit = computed(() => route.name === 'stock_alerts.edit');

const statusOptions = computed(() => {
  if (isEdit.value) {
    return [
      { label: 'Resolved', value: true },
      { label: 'Unresolved', value: false }
    ]
  }
  return [
    { label: 'Resolved', value: true, attrs: { disabled: true } },
    { label: 'Unresolved', value: false }
  ]
});

</script>
<template>
<div class="w-full bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-6 text-sm">
    <div class="bg-[#026aa7] text-white px-6 py-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold tracking-wide">
            {{ isEdit ? 'Edit stock alert' : 'Create stock alert' }}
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
                form="alert-form"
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
        id="alert-form"
        :actions="false"
        @submit="add"
    >
        <div class="p-6 space-y-6">
            <div>
                <h3 class="text-[11px] font-bold text-slate-400 tracking-wider uppercase mb-3 border-b border-slate-100 pb-1">
                    Alert Information
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="md:col-span-2 lg:col-span-2">
                        <FormKit
                            type="text"
                            name="name"
                            label="Alert name"
                            validation="required|length:4,170"
                            :errors="errorStore.validationErrors.name"
                            :classes="{}"
                        />
                    </div>
                    <div class="md:col-span-1">
                        <FormKit
                            type="select"
                            name="is_resolved"
                            label="Status"
                            placeholder="Select status"
                            :options="statusOptions"
                            validation="required"
                            :errors="errorStore.validationErrors.is_resolved"
                            :classes="{}"
                        />
                    </div>
                    <div class="md:col-span-1 lg:col-span-2">
                        <FormKit
                            type="select"
                            name="product_id"
                            label="Product"
                            placeholder="Select product"
                            :options="products.map(product => ({
                                label: product.name,
                                value: product.id
                            }))"
                            validation="required"
                            :errors="errorStore.validationErrors.product_id"
                            :classes="{}"
                        />
                    </div>
                    <div class="md:col-span-1">
                        <FormKit
                            type="select"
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
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-[11px] font-bold text-slate-400 tracking-wider uppercase mb-3 border-b border-slate-100 pb-1">
                    Notification Message
                </h3>
                <FormKit
                    type="textarea"
                    name="message"
                    label="Message"
                    rows="4"
                    validation="required|length:10,5000"
                    :errors="errorStore.validationErrors.message"
                    :classes="{}"
                />
            </div>

        </div>
    </FormKit>
</div>

</template>