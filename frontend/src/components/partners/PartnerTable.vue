<script setup>
import { usePartnerStore } from '@stores/PartnerStore.mjs';
import { useAuthStore } from '@stores/AuthStore.mjs';
import { computed } from 'vue';

const partnerStore = usePartnerStore()
const authStore = useAuthStore()

const { partners, sortField, sortOrder } = defineProps({
    partners: Array,
    sortField: String,
    sortOrder: String,
})

const isAdmin = computed(() => authStore.user?.role === 'admin')
const isManager = computed(() => authStore.user?.role === 'manager')

const emit = defineEmits(['sort'])

function sortBy(field) {
    let newSortOrder = 'asc'

    if (sortField === field) {
        newSortOrder = sortOrder === 'asc' ? 'desc' : 'asc'
    }

    emit('sort', {
        sort_by: field,
        sort: newSortOrder
    })
}
</script>

<template>
    <div class="border border-slate-200 rounded-md overflow-x-auto">
        <table class="w-full table-auto">
            <thead class="border-sky-800">
                <tr class="border-b border-slate-200">
                    <th @click="sortBy('name')" class="text-left ps-3 py-3 text-xs font-bold uppercase w-48">
                        Partner name <span v-if="sortField === 'name'">{{ sortOrder === 'asc' ? '▲' : '▼' }}</span>
                    </th>
                    <th @click="sortBy('contact_person')" class="text-left px-2 py-3 text-xs font-bold uppercase">
                        CONTACT <span v-if="sortField === 'contact_person'">{{ sortOrder === 'asc' ? '▲' : '▼'
                            }}</span>
                    </th>
                    <th @click="sortBy('type')" class="text-left px-2 py-3 text-xs font-bold uppercase">
                        TYPE <span v-if="sortField === 'type'">{{ sortOrder === 'asc' ? '▲' : '▼' }}</span>
                    </th>
                    <th class="text-left px-2 py-3 text-xs font-bold uppercase">EMAIL</th>
                    <th class="text-left px-2 py-3 text-xs font-bold uppercase">PHONE</th>
                    <th class="text-left px-2 py-3 text-xs font-bold uppercase w-64">ADDRESS</th>
                    <th class="text-left px-2 py-3 text-xs font-bold uppercase">TAX NO</th>
                    <th @click="sortBy('is_active')" class="text-center px-2 py-3 text-xs font-bold uppercase">
                        STATUS <span v-if="sortField === 'is_active'">{{ sortOrder === 'asc' ? '▲' : '▼' }}</span>
                    </th>
                    <th class="text-center px-2 py-3 text-xs font-bold uppercase">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="partner of partners" :key="partner.id"
                    class="border-b border-slate-200 bg-white last:border-b-0 hover:bg-slate-50 transition-colors">
                    <td class="ps-3 py-3 text-sm font-medium">
                        <RouterLink :to="{ name: 'partners.show', params: { id: partner.id } }"
                            class="hover:text-sky-700 transition-colors">
                            {{ partner.name }}
                        </RouterLink>
                    </td>
                    <td class="px-2 py-3 text-sm">{{ partner.contact_person }}</td>
                    <td class="px-2 py-3 text-sm">
                        <span class="font-semibold px-2 py-0.5 rounded-full text-sm"
                            :class="partner.type === 'supplier' ? 'text-blue-800' : 'text-slate-700'">
                            {{ partner.type === 'supplier' ? 'Supplier' : 'Customer' }}
                        </span>
                    </td>
                    <td class="px-2 py-3 text-sm text-sm max-w-[180px] truncate" :title="partner.email">{{ partner.email
                    }}</td>
                    <td class="px-2 py-3 text-sm whitespace-nowrap">{{ partner.phone ?? '–' }}</td>

                    <td class="px-2 py-1 text-sm ">
                        {{ partner.country ?? '' }} {{ partner.postcode ?? '' }}
                        {{ partner.city }}, {{ partner.street }} {{ partner.house_number }}
                    </td>
                    <td class="px-2 py-1 text-sm ">
                        {{ partner.tax_number }}
                    </td>
                    <td class="px-2 py-1 text-center">
                        <span class="px-2 py-1 text-sm" :class="partner.is_active
                            ? 'text-green-700 font-semibold'
                            : 'text-red-700 font-semibold'">
                            {{ partner.is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-2 py-2">
                        <div class="flex items-center justify-center gap-2">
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
                            <RouterLink v-if="isAdmin || isManager"
                                :to="{ name: 'partners.edit', params: { id: partner.id } }"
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
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>