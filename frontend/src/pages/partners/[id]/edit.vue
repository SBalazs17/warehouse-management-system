<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { usePartnerStore } from '@stores/PartnerStore.mjs';
import PartnerForm from '@components/partners/PartnerForm.vue';
import BaseLayout from '@layouts/BaseLayout.vue';

const route = useRoute()
const router = useRouter()
const partnerStore = usePartnerStore()
const partner = reactive({})
const errorMessage = ref('')
const successMessage = ref('')

onMounted(async () => {
  Object.assign(partner, await partnerStore.getPartner(route.params.id))
})

async function updatePartner(data) {
  errorMessage.value = ''

  try {
    await partnerStore.updatePartner(route.params.id, data)
    router.push({ name: 'partners.show', params: { id: route.params.id }, query: { updated: '1' } })
  } catch (error) {
    errorMessage.value = error?.response?.data?.message ?? 'Failed to update partner.'
  }
}

</script>
<template>
  <BaseLayout>
    <div class="container mx-auto px-4 py-6">
      <div v-if="partner.id" class="max-w-2xl mx-auto my-2">
        <div v-if="successMessage" class="mb-3 p-3 bg-green-50 border border-green-200 text-green-700 rounded text-sm">
          {{ successMessage }}
        </div>
        <div v-if="errorMessage" class="mb-3 p-3 bg-red-50 border border-red-200 text-red-700 rounded text-sm">
          {{ errorMessage }}
        </div>
        <PartnerForm v-if="partner.id" :partner :is-edit="true" @submit="updatePartner" />
      </div>
      <div v-else class="text-slate-500 py-4">
        Loading...
      </div>
    </div>
  </BaseLayout>
</template>
<route lang="yaml">
name: partners.edit
meta:
  title: Partner edit
  roles:
    - admin
    - manager
</route>
