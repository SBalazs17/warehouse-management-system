<script setup>
import { usePartnerStore } from '@stores/PartnerStore.mjs';
import { useRouter } from 'vue-router';

const { partner } = defineProps({
    partner: Object
})

const partnerStore = usePartnerStore()
const router = useRouter()

async function destroyPartner(partner) {
    await partnerStore.deletePartner(partner)
    router.push({ name: 'partners.index' })
}
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white h-full shadow-sm text-sm text-slate-700 overflow-hidden">

        <div class="bg-sky-700 px-4 py-3 flex items-center justify-between border-b border-sky-800 text-white">
            <h2 class="text-base font-semibold text-white">Partner details</h2>

            <div class="flex items-center gap-1">

                <RouterLink :to="{ name: 'partners.index' }"
                    class="p-2 rounded text-white hover:text-sky-100 hover:bg-white/10 transition-colors" title="Back">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </RouterLink>

                <RouterLink :to="{ name: 'partners.edit', params: { id: partner.id } }"
                    class="p-2 rounded text-white hover:text-amber-300 hover:bg-white/10 transition-colors"
                    title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </RouterLink>

                <button @click.prevent="destroyPartner(partner)"
                    class="p-2 rounded text-white hover:text-white hover:bg-red-500/80 transition-colors"
                    title="Delete">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>

            </div>
        </div>

        <div class="p-4">
            <div class="mb-5">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">PARTNER INFORMATION</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Partner name</p>
                        <p class="font-medium text-slate-900">{{ partner?.name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Contact person</p>
                        <p class="font-medium text-slate-900">{{ partner?.contact_person ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Type</p>
                        <p class="font-medium text-slate-900 capitalize">{{ partner?.type }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Status</p>
                        <div>
                            <span class="inline-flex items-center rounded-full text-sm font-medium"
                                :class="partner?.is_active ? 'text-green-700 font-semibold' : 'text-red-700 font-semibold'">
                                {{ partner?.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-slate-200 my-4" />

            <div>
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">CONTACT & ADDRESS</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Email</p>
                        <p class="font-medium text-slate-900">{{ partner?.email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Phone</p>
                        <p class="font-medium text-slate-900">{{ partner?.phone ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Country</p>
                        <p class="font-medium text-slate-900">{{ partner?.country ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Post code</p>
                        <p class="font-medium text-slate-900">{{ partner?.postcode }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Address</p>
                        <p class="font-medium text-slate-900">
                            {{ partner?.city }}, {{ partner?.street }} {{ partner?.house_number }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Tax number</p>
                        <p class="font-medium text-slate-900">{{ partner?.tax_number }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
