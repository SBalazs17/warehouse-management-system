<script setup>
import BaseLayout from '@layouts/BaseLayout.vue';
import { ref, reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router';
import { usePartnerStore } from '@stores/PartnerStore.mjs';
import PartnerDetails from '@components/partners/PartnerDetails.vue';
import PartnerOrders from '@components/partners/PartnerOrders.vue';

const partnerStore = usePartnerStore()
const partner = reactive({})
const route = useRoute()
const router = useRouter()
const showSuccess = ref(route.query.updated === '1')

onMounted(async () => {
  Object.assign(partner, await partnerStore.getPartner(route.params.id))
  if (showSuccess.value) {
    router.replace({ query: {} })
    setTimeout(() => showSuccess.value = false, 3000)
  }
})
</script>
<template>
  <BaseLayout>
    <div class="container mx-auto px-4 py-6">
      <div v-if="showSuccess" class="mb-3 p-3 bg-green-50 border border-green-200 text-green-700 rounded text-sm">
        Partner successfully updated.
      </div>
      <div v-if="partner.id" class="grid grid-cols-1 md:grid-cols-2 gap-6 my-2">
        <PartnerDetails :partner />
        <PartnerOrders :partner="partner" />
      </div>
      <div v-else class="text-slate-500 py-4">
        Loading...
      </div>
    </div>
  </BaseLayout>
</template>
<route lang="yaml">
name: partners.show
meta:
  title: Partner details
</route>