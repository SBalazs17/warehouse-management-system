<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';


defineProps({
    categories: Object,
    add: Function,
    errorStore: Object
})
const route = useRoute()
const isEdit = computed(() => route.name === 'categories.edit');
</script>
<template>
  <div class="w-full bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-6 text-sm">
    <div class="bg-[#026aa7] text-white px-6 py-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold tracking-wide">
            {{ isEdit ? 'Edit category' : 'Create category' }}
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
                form="category-form"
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
        id="category-form"
        :actions="false"
        @submit="add"
    >
        <div class="p-6 space-y-6">
            <div>
                <h3 class="text-[11px] font-bold text-slate-400 tracking-wider uppercase mb-3 border-b border-slate-100 pb-1">
                    Category Information
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <FormKit
                        type="text"
                        name="name"
                        label="Your Category name"
                        placeholder="mouse"
                        validation="required|length:3,254"
                        :classes="{}"
                        :errors="errorStore.validationErrors.name"
                    />
                    <FormKit
                        type="select"
                        name="category_id"
                        placeholder="There is no such thing."
                        label="Parent Category"
                        :options="categories.map(category => ({
                            label: category.name,
                            value: category.id
                        }))"
                        :classes="{}"
                        :errors="errorStore.validationErrors.parent_category_id"
                    />
                    <div class="md:col-span-2 mt-2">
                        <FormKit
                            type="textarea"
                            name="description"
                            label="Your Category description"
                            placeholder="Pariatur maxime velit is soluta odit qui hic."
                            rows="4"
                            validation="length:10,5000"
                            validation-visibility="live"
                            :classes="{}"
                            :errors="errorStore.validationErrors.description"
                        />
                    </div>
                </div>
            </div>

        </div>
    </FormKit>
</div>
</template>