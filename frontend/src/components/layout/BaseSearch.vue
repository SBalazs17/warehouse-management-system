<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useProductStore } from '@stores/ProductStore.mjs'
import { searchProducts } from '@utils/stock.mjs'

const router = useRouter()
const productStore = useProductStore()

const search = ref('')
const isOpen = ref(false)
const searchRef = ref(null)
const activeIndex = ref(0)

const results = computed(() => {
  const text = search.value.trim()

  if (text.length < 2) return []

  return searchProducts(productStore.products, text).slice(0, 8)
})

watch(results, () => {
  activeIndex.value = 0
})

function onInput() {
  isOpen.value = search.value.trim().length >= 2
}

function reopen() {
  if (search.value.trim().length >= 2) {
    isOpen.value = true
  }
}

function close() {
  isOpen.value = false
}

function selectResult() {
  close()
  search.value = ''
}

function moveDown() {
  if (results.value.length === 0) return

  activeIndex.value = (activeIndex.value + 1) % results.value.length
}

function moveUp() {
  if (results.value.length === 0) return

  activeIndex.value = (activeIndex.value - 1 + results.value.length) % results.value.length
}

function openActive() {
  const product = results.value[activeIndex.value]

  if (!product) return

  router.push('/products/' + product.id)
  selectResult()
}

function handleClickOutside(event) {
  if (searchRef.value && !searchRef.value.contains(event.target)) {
    close()
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

<template>
  <div ref="searchRef" class="relative w-full sm:w-72 sm:shrink-0 lg:w-96">
    <input
      v-model="search"
      type="text"
      placeholder="Search by name, SKU or barcode..."
      class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:border-gray-500 focus:outline-none"
      @input="onInput"
      @focus="reopen"
      @keyup.esc="close"
      @keydown.down.prevent="moveDown"
      @keydown.up.prevent="moveUp"
      @keydown.enter.prevent="openActive"
    />

    <div
      v-if="isOpen"
      class="absolute left-0 right-0 top-full z-50 mt-2 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg sm:left-auto sm:w-96"
    >
      <p v-if="results.length === 0" class="px-4 py-3 text-sm text-gray-500">No products found.</p>

      <RouterLink
        v-for="(product, index) in results"
        :key="product.id"
        :to="`/products/${product.id}`"
        class="block border-b border-gray-100 px-4 py-2 last:border-b-0"
        :class="index === activeIndex ? 'bg-sky-50' : 'hover:bg-gray-50'"
        @click="selectResult"
        @mouseenter="activeIndex = index"
      >
        <p class="truncate text-sm font-medium text-gray-800">{{ product.name }}</p>
        <div class="mt-0.5 flex flex-wrap justify-between gap-x-4 text-xs text-gray-500">
          <span>SKU: {{ product.sku }}</span>
          <span>EAN: {{ product.ean }}</span>
          <span>{{ product.unit_price }} &euro;</span>
        </div>
      </RouterLink>
    </div>
  </div>
</template>