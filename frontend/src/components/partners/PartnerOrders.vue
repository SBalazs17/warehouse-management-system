<script setup>
import { computed } from 'vue'

const { partner } = defineProps({
    partner:  Object,
})

const cardTitle = computed(() => {
    return partner.type === 'supplier' ? 'Partner movements' : 'Partner orders'
})

const activityList = computed(() => {
    if (partner.type === 'supplier') {
        return partner.stock_movements || []
    }
    return partner.orders || []
})

function formatDate(date) {
    return new Date(date).toLocaleDateString('hu-HU')
}

function formatPrice(price) {
    return Number(price).toLocaleString('hu-HU', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }) + ' €'
}

function getStatusDetails(item) {
    if (partner.type === 'supplier') {
        switch (item.type) {
            case 'inbound': return { text: 'Inbound', classes: 'text-green-800' }
            case 'return': return { text: 'Return', classes: 'text-purple-800' }
            case 'transfer': return { text: 'Transfer', classes: 'text-blue-800' }
            default: return { text: item.type, classes: 'text-slate-800' }
        }
    }
    
    switch (item.status) {
        case 'done': return { text: 'Done', classes: 'text-green-800' }
        case 'pending': return { text: 'Pending', classes: 'text-amber-800' }
        case 'confirmed': return { text: 'Confirmed', classes: 'text-blue-800' }
        case 'picking': return { text: 'Picking', classes: 'text-purple-800' }
        case 'cancelled': return { text: 'Cancelled', classes: 'text-slate-800' }
        default: return { text: item.status, classes: 'text-slate-800' }
    }
}
</script>

<template>
    <div class="border border-slate-200 rounded-md bg-white h-full shadow-sm text-sm text-slate-700 overflow-hidden">
        <div class="bg-sky-700 px-4 py-3 flex items-center justify-between border-b border-sky-800 text-white">
        <h2 class="text-base font-semibold text-white py-2">
            {{ cardTitle }}
        </h2>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-4 gap-4 py-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                <span>Reference</span>
                <span>Date</span>
                <span>Total</span>
                <span>Status</span>
            </div>
         <div v-if="activityList.length > 0" class="divide-y divide-slate-100">

            <div v-for="item in activityList" :key="item.id" 
                class="grid grid-cols-4 gap-4 items-center py-3">
      
                    <span class="font-semibold text-slate-800">
                        {{ partner.type === 'supplier' ? item.reference_number : `ORD - ${item.id}` }}
                    </span>
                    <span class="font-semibold text-slate-500">
                        {{ formatDate(item.created_at) }}
                    </span>
                
                     <span class="font-semibold text-slate-700">
                         {{  formatPrice(item.total) }}
                    </span>
                
                    <span 
                        class="text-sm font-semibold uppercase p-2"
                        :class="getStatusDetails(item).classes">
                        {{ getStatusDetails(item).text }}
                    </span>
                </div>
            </div>
 
            <div v-else class="text-slate-400 text-sm py-4 text-center">
            {{ partner.type === 'supplier' ? 'This partner has no movements yet.' : 'This partner has no orders yet.' }}
           </div>
        </div>
    </div>
</template>
