<script setup>
defineProps({
    sku: String,
    ean: String,
    name: String,
    description: String,
    unit_price: String,
    id: Number,
    unit: String,
    min_stock: Number,
    is_active: Boolean,
    category: Object,
    inventories: Array,
    user1: Boolean,
    user2: Boolean,
    deleteProduct: Function,
})
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const isProductEdit = computed(() => route.name === 'products.edit');
const isProductShow = computed(() => route.name === 'products.show');
</script>

<template>
  <div class="hidden 2xl:block mt-8 overflow-x-auto rounded-lg border border-slate-200">
      <table class="w-full min-w-max">
        <thead>
          <tr class="border-b border-slate-200 bg-sky-700">
            <th class="px-3 py-3 text-left text-sm font-semibold">
              SKU 
            </th>
            <th class="px-2 py-3 text-left text-sm font-semibold">
              EAN
            </th>
            <th class="px-2 py-3 text-left text-sm font-semibold w-5 md:w-10 lg:w-20 whitespace-normal break-words">
              NAME
            </th>
            <th class="px-2 py-3 text-left text-sm font-semibold w-60 whitespace-normal break-words">
              DESCRIPTION
            </th>
            <th class="px-2 py-3 text-left text-sm font-semibold">
              UNIT PRICE
            </th>
             <th class="px-2 py-3 text-left text-sm font-semibold">
              UNIT
            </th>
            <th class="px-2 py-3 text-left text-sm font-semibold">
              MIN STOCK
            </th>
            <th class="px-2 py-3 text-center text-sm font-semibold">
              STATUS
            </th>
            <th class="px-2 py-3 text-left text-sm font-semibold md:w-20 lg:w-30">
              CATEGORY
            </th>
            <th class="px-2 py-3 text-left text-sm font-semibold">
              WAREHOUSE
            </th>
            <th class="px-2 py-3 text-left text-sm font-semibold">
              LOCATION
            </th>
            <th class="px-3 py-3 text-center text-sm font-semibold">ACTIONS</th>
          </tr>
        </thead>

        <tbody class="bg-white">
          <template v-if="inventories?.length">
          <tr v-for="inventory in inventories"
            :key="inventory.id"
            class="border-b border-slate-200 last:border-b-0 hover:bg-slate-50"
          >
            <td class="px-3 py-2 text-sm font-medium text-slate-800 w-[5%] whitespace-normal break-words:">{{ sku }}</td>
            <td class="px-2 py-2 text-sm text-slate-600 max-w-[2%] whitespace-normal break-words">{{ ean }}</td>
            <td class="px-2 py-2 text-sm text-slate-600 max-w-[3%] whitespace-normal break-words">{{ name }}</td>
            <td class="px-2 py-2 text-sm text-slate-600 max-w-[5%] whitespace-normal break-words">{{ description }}</td>
            <td class="px-2 py-2 text-sm text-slate-600"><span>{{ unit_price }} &euro;</span></td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ inventory.quantity }} {{ unit }}</td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ min_stock }}</td>
            <td class="px-2 py-2 text-center">
              <span class="px-2 py-1 text-sm font-semibold" :class="is_active ? 'text-green-700':'text-red-700'">
                {{ is_active ? 'Active' : 'Inactive' }}
              </span>
            </td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ category?.name ?? category.id }}</td>
            <td class="px-2 py-2 text-sm text-slate-600 max-w-[5%] whitespace-normal break-words">{{ inventory.warehouse?.name ?? inventory.warehouse.id }}</td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ inventory.location?.code ?? inventory.location.id }}</td>
            <td class="px-3 py-2">
              <div class="flex justify-center gap-2">
                  <RouterLink :to="{ name: 'products.index' }"
                    class="p-2 rounded text-slate-500 hover:bg-slate-100 hover:text-slate-600 transition-colors" title="Back">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </RouterLink>

                <RouterLink v-if="user2 && !isProductShow"
                  :to="`/products/${id}`"
                  class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-sky-600"
                  title="View"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </RouterLink>

                <RouterLink
                  v-if="user2 && !isProductEdit"
                  :to="`/products/${id}/edit`"
                  class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-amber-600"
                  title="Edit"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </RouterLink>

                <button
                  v-if="user1"
                  type="button"
                  class="rounded p-2 text-slate-400 transition-colors hover:bg-slate-100 hover:text-red-600"
                  title="Delete"
                  @click="deleteProduct(id)"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </div>
            </td>
          
          </tr>
          </template>
          <tr v-else
            class="border-b border-slate-200 last:border-b-0 hover:bg-slate-50"
          >
            <td class="px-3 py-2 text-sm font-medium text-slate-800">{{ sku }}</td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ ean }}</td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ name }}</td>
            <td class="px-2 py-2 text-sm text-slate-600 max-w-[20%] whitespace-normal break-words">{{ description }}</td>
            <td class="px-2 py-2 text-sm text-slate-600"><span> {{ unit_price }} &euro;</span></td>
            <td class="px-2 py-2 text-sm text-slate-600">0 {{ unit }}</td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ min_stock }}</td>
            <td class="px-2 py-2 text-center">
              <span class="px-2 py-1 text-sm font-semibold" :class="is_active ? 'text-green-700':'text-red-700'">
                {{ is_active ? 'Active' : 'Inactive' }}
              </span>
            </td>
            <td class="px-2 py-2 text-sm text-slate-600">{{ category?.name ?? category.id }}</td>
            <td class="px-2 py-2 text-sm text-slate-600">There is no such thing.</td>
            <td class="px-2 py-2 text-sm text-slate-600">There is no such thing.</td>
            <td class="px-3 py-2">
              <div class="flex justify-center gap-2">
                   <RouterLink :to="{ name: 'products.index' }"
                    class="p-2 rounded text-slate-500 hover:bg-slate-100 hover:text-slate-600 transition-colors" title="Back">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </RouterLink>

                <RouterLink
                  v-if="user2 && !isProductShow"
                  :to="`/products/${id}`"
                  class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-sky-600"
                  title="View"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </RouterLink>

                <RouterLink
                  v-if="user2 && !isProductEdit"
                  :to="{ name:'products.edit'}"
                  class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-amber-600"
                  title="Edit"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </RouterLink>

                <button
                  v-if="user1"
                  type="button"
                  class="rounded p-2 text-slate-400 transition-colors hover:bg-slate-100 hover:text-red-600"
                  title="Delete"
                  @click="deleteProduct(id)"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="block 2xl:hidden mt-4 space-y-4">
      <template v-if="inventories?.length">
        <div v-for="inventory in inventories" :key="inventory.id" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 flex flex-col gap-3">
          <div class="flex justify-between items-start border-b border-slate-100 pb-2">
            <div>
              <span class="text-xs font-semibold uppercase text-slate-400 block">Product</span>
              <h3 class="text-lg font-bold text-slate-800">{{ name }}</h3>
              <span class="text-xs text-slate-500">SKU: {{ sku }} | EAN: {{ ean }}</span>
            </div>
            <span class="px-2 py-1 rounded text-xs font-semibold" :class="is_active ? 'text-green-700':'text-red-700'">
              {{ is_active ? 'Active' : 'Inactive' }}
            </span>
          </div>

          <div class="grid grid-cols-2 gap-x-2 gap-y-3 text-sm">
            <div><span class="text-xs text-slate-400 block font-medium">Price</span><span class="font-semibold text-slate-700">{{ unit_price }} &euro; / {{ inventory.quantity }} {{ unit }}</span></div>
            <div><span class="text-xs text-slate-400 block font-medium">Min Stock</span><span class="text-slate-600">{{ min_stock }}</span></div>
            <div><span class="text-xs text-slate-400 block font-medium">Category</span><span class="text-slate-600">{{ category?.name ?? category.id }}</span></div>
            <div><span class="text-xs text-slate-400 block font-medium">Warehouse</span><span class="font-medium text-slate-700">{{ inventory.warehouse?.name ?? inventory.warehouse.id }}</span></div>
            <div class="col-span-2"><span class="text-xs text-slate-400 block font-medium">Location</span><span class="text-slate-600">{{ inventory.location?.code ?? inventory.location.id }}</span></div>
            <div v-if="description" class="col-span-2"><span class="text-xs text-slate-400 block font-medium">Description</span><p class="text-xs text-slate-500 mt-0.5 break-words">{{ description }}</p></div>
          </div>

          <div class="flex justify-start gap-2 border-t border-slate-100 pt-3 mt-1">  <RouterLink :to="{ name: 'products.index' }"
                    class="p-2 rounded text-slate-500 hover:bg-slate-100 hover:text-slate-600 transition-colors" title="Back">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </RouterLink>

                <RouterLink v-if="user2 && !isProductShow"
                  :to="`/products/${id}`"
                  class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-sky-600"
                  title="View"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </RouterLink>

                <RouterLink
                  v-if="user2 && !isProductEdit"
                  :to="`/products/${id}/edit`"
                  class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-amber-600"
                  title="Edit"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </RouterLink>

                <button
                  v-if="user1"
                  type="button"
                  class="rounded p-2 text-slate-400 transition-colors hover:bg-slate-100 hover:text-red-600"
                  title="Delete"
                  @click="deleteProduct(id)"
                >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </div>
        </div>
        </template>
            <div v-else class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 flex flex-col gap-3">
          <div class="flex justify-between items-start border-b border-slate-100 pb-2">
            <div>
              <span class="text-xs font-semibold uppercase text-slate-400 block">Product</span>
              <h3 class="text-lg font-bold text-slate-800">{{ name }}</h3>
              <span class="text-xs text-slate-500">SKU: {{ sku }} | EAN: {{ ean }}</span>
            </div>
            <span class="px-2 py-1 rounded text-xs font-semibold" :class="is_active ? 'text-green-700':'text-red-700'">
              {{ is_active ? 'Active' : 'Inactive' }}
            </span>
          </div>

          <div class="grid grid-cols-2 gap-x-2 gap-y-3 text-sm">
            <div><span class="text-xs text-slate-400 block font-medium">Price</span><span class="font-semibold text-slate-700">{{ unit_price }} &euro; / 0 {{ unit }}</span></div>
            <div><span class="text-xs text-slate-400 block font-medium">Min Stock</span><span class="text-slate-600">{{ min_stock }}</span></div>
            <div><span class="text-xs text-slate-400 block font-medium">Category</span><span class="text-slate-600">{{ category?.name ?? category.id }}</span></div>
            <div><span class="text-xs text-slate-400 block font-medium">Warehouse</span><span class="font-medium text-slate-700">There is no such thing.</span></div>
            <div class="col-span-2"><span class="text-xs text-slate-400 block font-medium">Location</span><span class="text-slate-600">There is no such thing.</span></div>
            <div v-if="description" class="col-span-2"><span class="text-xs text-slate-400 block font-medium">Description</span><p class="text-xs text-slate-500 mt-0.5 break-words">{{ description }}</p></div>
          </div>

          <div class="flex justify-start gap-2 border-t border-slate-100 pt-3 mt-1">  <RouterLink :to="{ name: 'products.index' }"
                    class="p-2 rounded text-slate-500 hover:bg-slate-100 hover:text-slate-600 transition-colors" title="Back">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </RouterLink>

                <RouterLink v-if="user2 && !isProductShow"
                  :to="`/products/${id}`"
                  class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-sky-600"
                  title="View"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </RouterLink>

                <RouterLink
                  v-if="user2 && !isProductEdit"
                  :to="`/products/${id}/edit`"
                  class="rounded p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-amber-600"
                  title="Edit"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </RouterLink>

                <button
                  v-if="user1"
                  type="button"
                  class="rounded p-2 text-slate-400 transition-colors hover:bg-slate-100 hover:text-red-600"
                  title="Delete"
                  @click="deleteProduct(id)"
                >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </div>
        </div>
        </div>
</template>