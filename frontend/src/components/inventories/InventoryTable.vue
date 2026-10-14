<script setup>
defineProps({
    id: Number,
    quantity: Number,
    reserved_quantity: Number,
    product: Object,
    warehouse: Object,
    location: Object,
    user1: Boolean,
    user2: Boolean,
    deleteInvetory: Function,
})
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const isInventorEdit = computed(() => route.name === 'inventories.edit');
const isInventorShow = computed(() => route.name === 'inventories.show');
</script>

<template>
  <div>
    <div class="hidden md:block mt-8 overflow-x-auto rounded-lg border border-slate-200">
      <table class="w-full min-w-max">
        <thead>
          <tr class="border-b border-slate-200 bg-sky-700 text-white">
            <th class="px-3 py-3 text-left text-sm font-semibold">QUANTITY</th>
            <th class="px-2 py-3 text-left text-sm font-semibold">RESERVED QUANTITY</th>
            <th class="px-2 py-3 text-left text-sm font-semibold w-4 md:w-20 lg:w-30 whitespace-normal break-words">PRODUCT</th>
            <th class="px-2 py-3 text-center text-sm font-semibold">WAREHOUSE</th>
            <th class="px-2 py-3 text-center text-sm font-semibold">LOCATION</th>
            <th class="px-3 py-3 text-center text-sm font-semibold">ACTIONS</th>
          </tr>
        </thead>

        <tbody class="bg-white">
          <tr class="border-b border-slate-200 last:border-b-0 hover:bg-slate-50">
            <td class="px-3 py-2 text-sm font-medium text-slate-800">{{ quantity }}</td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ reserved_quantity }}</td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ product?.name }}</td>
            <td class="px-2 py-2 text-center text-sm text-slate-600">{{ warehouse?.name }}</td>
            <td class="px-2 py-2 text-center text-sm text-slate-600">{{ location?.code }}</td>
            <td class="px-3 py-2">
              <div class="flex justify-center gap-2">
                <RouterLink :to="{ name: 'inventories.index' }" class="p-2 rounded text-slate-500 hover:bg-slate-100 hover:text-slate-600 transition-colors" title="Back">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </RouterLink>
                <RouterLink v-if="user2 && !isInventorShow" :to="`/inventories/${id}`" class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-sky-600" title="View">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </RouterLink>
                <RouterLink v-if="user2 && !isInventorEdit" :to="`/inventories/${id}/edit`" class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-amber-600" title="Edit">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </RouterLink>
                <button v-if="user1" type="button" class="rounded p-2 text-slate-400 transition-colors hover:bg-slate-100 hover:text-red-600" title="Delete" @click="deleteInvetory(id)">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="block md:hidden mt-4">
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 flex flex-col gap-3">
        <div class="border-b border-slate-100 pb-2">
          <span class="text-xs font-semibold uppercase text-slate-400 block">Inventory Item</span>
          <h3 class="text-base font-bold text-slate-800">{{ product?.name }}</h3>
        </div>
        <div class="grid grid-cols-2 gap-x-2 gap-y-3 text-sm">
          <div>
            <span class="text-xs text-slate-400 block font-medium">Quantity</span>
            <span class="text-lg font-bold text-slate-800">{{ quantity }}</span>
          </div>
          <div>
            <span class="text-xs text-slate-400 block font-medium">Reserved Quantity</span>
            <span class="text-lg font-semibold">{{ reserved_quantity }}</span>
          </div>
          <div>
            <span class="text-xs text-slate-400 block font-medium">Warehouse</span>
            <span class="font-medium text-slate-600">{{ warehouse?.name }}</span>
          </div>
          <div>
            <span class="text-xs text-slate-400 block font-medium">Location Code</span>
            <span class="text-slate-600 font-mono px-1.5 py-0.5 rounded">{{ location?.code }}</span>
          </div>
        </div>
        <div class="flex justify-start gap-2 border-t border-slate-100 pt-3 mt-1">
          <RouterLink :to="{ name: 'inventories.index' }" class="p-2 rounded text-slate-500 hover:bg-slate-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
          </RouterLink>
          <RouterLink v-if="user2 && !isInventorShow" :to="`/inventories/${id}`" class="p-2 rounded text-slate-500 hover:bg-slate-100 hover:text-sky-600 transition-colors">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
          </RouterLink>
          <RouterLink v-if="user2 && !isInventorEdit" :to="`/inventories/${id}/edit`" class="p-2 rounded text-slate-500 hover:bg-slate-100 hover:text-amber-600 transition-colors">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
          </RouterLink>
          <button v-if="user1" type="button" class="p-2 rounded text-slate-400 hover:bg-slate-100 hover:text-red-600 transition-colors" @click="deleteInvetory(id)">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
          </button>
        </div>

      </div>
    </div>
  </div>
</template>