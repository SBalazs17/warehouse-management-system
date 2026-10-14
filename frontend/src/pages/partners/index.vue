<script setup>
import BaseLayout from '@layouts/BaseLayout.vue'
import Pagination from '@components/common/Pagination.vue'
import { onMounted, ref, computed } from 'vue'
import { usePartnerStore } from '@stores/PartnerStore.mjs'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@stores/AuthStore.mjs'
import PartnerMobileCard from '@components/partners/PartnerMobileCard.vue'
import PartnerTabletCard from '@components/partners/PartnerTabletCard.vue'
import PartnerTable from '@components/partners/PartnerTable.vue'
import StatsCard from '@components/common/StatsCard.vue'


const partnerStore = usePartnerStore()
const authStore = useAuthStore()
const route = useRoute()
const router = useRouter()
const search = ref('')
const typeFilter = ref('')
const countryFilter = ref('')
const statusFilter = ref('')
const countries = ref([])
const sortField = ref('name')
const sortOrder = ref('asc')
const perPage = ref(20)
const showSuccess = ref(route.query.created === '1')
const isLoading = ref(true)

const isAdmin = computed(() => authStore.user?.role === 'admin')
const isManager = computed(() => authStore.user?.role === 'manager')

const totalPartners = computed(() => {
    return partnerStore.stats.total_partners
})

const totalCustomers = computed(() => {
    return partnerStore.stats.total_customers
})

const totalSuppliers = computed(() => {
    return partnerStore.stats.total_suppliers
})

const openComplaints = computed(() => {
    return partnerStore.stats.open_complaints
})

async function loadPartners(page = 1) {
    await partnerStore.getPartners({
        page: page,
        per_page: perPage.value,
        search: search.value,
        type: typeFilter.value,
        country: countryFilter.value,
        is_active: statusFilter.value,
        sort_by: sortField.value,
        sort: sortOrder.value
    })
}

async function applyFilter() {
    await loadPartners(1)
}

async function applySort(sort) {
    sortField.value = sort.sort_by
    sortOrder.value = sort.sort

    await loadPartners(partnerStore.pagination.current_page)
}

async function changePage(page) {
    if (page >= 1 && page <= partnerStore.pagination.last_page) {
        await loadPartners(page)
    }
}

async function changePerPage(newPerPage) {
    perPage.value = newPerPage
    await loadPartners(1)
}

onMounted(async () => {
    await loadPartners(1)
    countries.value = await partnerStore.getCountries()
    isLoading.value = false

    if (showSuccess.value) {
        router.replace({ query: {} })
        setTimeout(() => showSuccess.value = false, 3000)
    }
})

async function downloadExcel() {
    const allPartners = await partnerStore.exportPartners({
        search: search.value,
        type: typeFilter.value,
        country: countryFilter.value,
        is_active: statusFilter.value,
        sort_by: sortField.value,
        sort: sortOrder.value
    })

    const headers = ['ID', 'Name', 'Contact Person', 'Type', 'Email', 'Phone', 'Country', 'Postcode', 'City', 'Street', 'House Number', 'Tax Number', 'Status'];

    const rows = allPartners.map(p => [
        p.id,
        `"${p.name.replace(/"/g, '""')}"`,
        `"${p.contact_person ?? ''}"`,
        p.type,
        p.email,
        `"${p.phone ?? ''}"`,
        `"${p.country ?? ''}"`,
        `"${p.postcode ?? ''}"`,
        `"${p.city ?? ''}"`,
        `"${p.street ?? ''}"`,
        `"${p.house_number ?? ''}"`,
        `"${p.tax_number ?? ''}"`,
        p.is_active ? 'Active' : 'Inactive'
    ]);

    const csvContent = "\uFEFF" + [headers.join(';'), ...rows.map(e => e.join(';'))].join('\n');

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.setAttribute("href", url);
    link.setAttribute("download", `partners_export_${new Date().toISOString().slice(0, 10)}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<template>
    <BaseLayout>
        <div class="p-6 w-full overflow-hidden">
            <div v-if="showSuccess" class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded text-sm">
                Partner successfully created.
            </div>
            <div class="flex justify-between items-center mb-6">
                <h1>Partners</h1>
            </div>

            <div v-if="isLoading" class="text-slate-500 py-4">
                Loading...
            </div>

            <div v-else>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <StatsCard title="Total partners" :value="totalPartners" description="active connections"
                        color="text-slate-800" />

                    <StatsCard title="Customers" :value="totalCustomers" description="active customers"
                        color="text-green-800" />

                    <StatsCard title="Suppliers" :value="totalSuppliers" description="active suppliers"
                        color="text-blue-800" />

                    <StatsCard title="Open complaints" :value="openComplaints" description="under management"
                        color="text-amber-800" />
                </div>

                <div class="flex items-center gap-3 mb-6 flex-wrap">
                    <input v-model="search" type="text" placeholder="Search partners..."
                        class="border border-slate-200 p-2 rounded-md flex-1" @input="applyFilter" />

                    <select v-model="typeFilter" class="border border-slate-200 p-2 rounded-md" @change="applyFilter">
                        <option value="">All types</option>
                        <option value="supplier">Supplier</option>
                        <option value="customer">Customer</option>
                    </select>
                    <select v-model="countryFilter" class="border border-slate-200 p-2 rounded-md"
                        @change="applyFilter">
                        <option value="">All countries</option>
                        <option v-for="country in countries" :key="country" :value="country">
                            {{ country }}
                        </option>
                    </select>
                    <select v-model="statusFilter" class="border border-slate-200 p-2 rounded-md" @change="applyFilter">
                        <option value="">All statuses</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                    <RouterLink v-if="isAdmin || isManager" :to="{ name: 'partners.create' }"
                        class="bg-sky-700 text-white text-sm font-semibold border border-sky-800 hover:bg-sky-800 px-4 py-2 rounded-md">
                        + New partner
                    </RouterLink>
                    <button @click.prevent="downloadExcel"
                        class="bg-emerald-600 text-white rounded-md hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-2 text-sm font-semibold px-2 py-2">
                        Export Excel
                    </button>
                </div>
                <div class="md:hidden">
                    <PartnerMobileCard :partners="partnerStore.partners" />
                </div>
                <div class="hidden md:block lg:hidden">
                    <PartnerTabletCard :partners="partnerStore.partners" />
                </div>
                <div class="hidden lg:block">
                    <PartnerTable :partners="partnerStore.partners" :sort-field="sortField" :sort-order="sortOrder"
                        @sort="applySort" />
                </div>
                <Pagination :pagination="partnerStore.pagination" :per-page="perPage" @change-page="changePage"
                    @change-per-page="changePerPage" />
            </div>
        </div>
    </BaseLayout>
</template>
<route lang="yaml">
name: partners.index
meta:
  title: Partners
</route>