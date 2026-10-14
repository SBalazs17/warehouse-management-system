<script setup>
import { usePartnerStore } from '@stores/PartnerStore.mjs';
import { useAuthStore } from '@stores/AuthStore.mjs';
import { computed } from 'vue';

const partnerStore = usePartnerStore()
const authStore = useAuthStore()

const { partners } = defineProps({
    partners: {
        type: Array,
        default: () => []
    }
})

const isAdmin = computed(() => authStore.user?.role === 'admin')
const isManager = computed(() => authStore.user?.role === 'manager')
</script>

<template>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div v-for="partner of partners" :key="partner.id"
            class="bg-white border border-slate-200 rounded-md flex flex-col justify-between overflow-hidden">

            <div>
                <div
                    class="flex justify-between items-start rounded-t-md bg-sky-700 border-sky-800 text-white gap-2 p-4 mb-3">
                    <RouterLink :to="{ name: 'partners.show', params: { id: partner.id } }"
                        class="text-base font-bold text-white hover:text-sky-200 transition-colors break-words max-w-[70%]">
                        {{ partner.name }}
                    </RouterLink>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded whitespace-nowrap"
                        :class="partner.type === 'supplier' ? 'bg-sky-100 text-sky-900 rounded-xs' : 'bg-white text-sky-900 rounded-xs'">
                        {{ partner.type === 'supplier' ? 'Supplier' : 'Customer' }}
                    </span>
                </div>

                <div class="space-y-2 text-sm text-slate-650 p-4 mb-4">
                    <div class="flex justify-between border-b border-slate-100 pb-1">
                        <span class="text-slate-400 font-medium pe-1">Contact:</span>
                        <span class="text-slate-800 font-medium">{{ partner.contact_person }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-1 break-all">
                        <span class="text-slate-400 font-medium whitespace-nowrap pe-1">Email:</span>
                        <span class="text-slate-800">{{ partner.email }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-1">
                        <span class="text-slate-400 font-medium">Phone:</span>
                        <span class="text-slate-800">{{ partner.phone ?? '–' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-1">
                        <span class="text-slate-400 font-medium">Tax No:</span>
                        <span class="text-slate-800 font-mono">{{ partner.tax_number }}</span>
                    </div>
                    <div class="flex flex-col pt-1">
                        <span class="text-slate-400 font-medium mb-0.5">Address:</span>
                        <span class="text-slate-700 bg-slate-50 p-2 rounded text-xs leading-relaxed">
                            {{ partner.country ?? '' }} {{ partner.postcode ?? '' }}
                            {{ partner.city }}, {{ partner.street }} {{ partner.house_number }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center pt-3 border-t border-slate-100 mt-auto px-4 pb-4">
                <span class="text-xs font-bold uppercase px-2 py-1 rounded"
                    :class="partner.is_active ? 'text-green-700' : 'text-red-700'">
                    {{ partner.is_active ? 'Active' : 'Inactive' }}
                </span>

                <div class="flex items-center gap-1">
                    <RouterLink :to="{ name: 'partners.show', params: { id: partner.id } }"
                        class="p-2 rounded text-slate-500 hover:text-sky-600 hover:bg-slate-100 transition-colors"
                        title="View">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </RouterLink>
                    <RouterLink v-if="isAdmin || isManager" :to="{ name: 'partners.edit', params: { id: partner.id } }"
                        class="p-2 rounded text-slate-500 hover:text-amber-600 hover:bg-slate-100 transition-colors"
                        title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </RouterLink>
                    <button v-if="isAdmin" @click="partnerStore.deletePartner(partner)"
                        class="p-2 rounded text-slate-400 hover:text-red-500/80 hover:bg-slate-100 transition-colors"
                        title="Delete">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            </div>

        </div>
    </div>
</template>