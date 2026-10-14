<script setup>
const { pagination, perPage } = defineProps({
    pagination: Object,
    perPage: Number
})

const emit = defineEmits([
    'change-page',
    'change-per-page'
])

function changePage(page) {
    emit('change-page', page)
}

function changePerPage(event) {
    emit('change-per-page', Number(event.target.value))
}
</script>

<template>
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4
               pt-4 border-t border-slate-100 text-sm text-slate-600">

        <div class="flex items-center gap-2">
            <span>Rows per page:</span>
            <select :value="perPage" @change="changePerPage" class="border border-slate-200 p-1 rounded-md bg-white
                       focus:outline-none focus:border-sky-500">
                <option :value="10">10</option>
                <option :value="20">20</option>
                <option :value="50">50</option>
                <option :value="100">100</option>
            </select>
        </div>

        <span>
            Page
            <strong>{{ pagination.current_page }}</strong>
            of
            <strong>{{ pagination.last_page }}</strong>
            ({{ pagination.total }} total items)
        </span>

        <div class="flex gap-2">
            <button :disabled="pagination.current_page === 1" @click="changePage(pagination.current_page - 1)" class="px-3 py-1.5 border border-slate-200 rounded-md
                       bg-white hover:bg-slate-50
                       disabled:opacity-50
                       disabled:hover:bg-white transition-colors">
                Previous
            </button>

            <button :disabled="pagination.current_page === pagination.last_page"
                @click="changePage(pagination.current_page + 1)" class="px-3 py-1.5 border border-slate-200 rounded-md
                       bg-white hover:bg-slate-50
                       disabled:opacity-50
                       disabled:hover:bg-white transition-colors">
                Next
            </button>
        </div>
    </div>
</template>
