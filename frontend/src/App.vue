<script setup>
import { onMounted } from 'vue';
import { useAuthStore } from '@stores/AuthStore.mjs';
import { useCategoryStore } from '@stores/CategoryStore.mjs';
import { useInventoryStore } from '@stores/InventoryStore.mjs';
import { usePartnerStore } from '@stores/PartnerStore.mjs';
import { useProductStore } from '@stores/ProductStore.mjs';
import { useOrderStore } from '@stores/OrderStore.mjs';
import { useStockMovementStore } from '@stores/StockMovementStore.mjs';
import { useStockMovementItemStore } from '@stores/StockMovementItemStore.mjs';

const authStore = useAuthStore();
const stockStore = useStockMovementStore();
const itemStore = useStockMovementItemStore();

onMounted(async () => {
  if (!authStore.isLoggedIn) return;

  try {
    await useCategoryStore().categoriesget();
    await usePartnerStore().getPartners();
    await useProductStore().productsget();
    await useInventoryStore().inventoriesget();
    await useOrderStore().getOrders();
    await stockStore.getStockMovements();
    await itemStore.getStockMovementsItems();
  } catch (error) {
    console.error('API hiba az App.vue betöltésekor:', error);
  }
});
</script>

<template>
  <RouterView />
</template>