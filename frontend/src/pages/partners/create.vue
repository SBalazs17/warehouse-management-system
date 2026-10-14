<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { usePartnerStore } from '@stores/PartnerStore.mjs';
import PartnerForm from '@components/partners/PartnerForm.vue';
import BaseLayout from '@layouts/BaseLayout.vue';

const router = useRouter()
const partnerStore = usePartnerStore()

const partner = reactive({
  name: '',
  contact_person: '',
  type: 'customer',
  email: '',
  phone: '',
  postcode: '',
  city: '',
  street: '',
  house_number: '',
  tax_number: '',
  is_active: true,
  notes: ''
})

const errorMessage = ref('')

async function createPartner(data) {
  errorMessage.value = ''

  try {
    await partnerStore.createPartner(data)
    router.push({ name: 'partners.index', query: { created: '1' } })
  } catch (error) {
    errorMessage.value = error?.response?.data?.message ?? 'Failed to create partner.'
  }
}
</script>

<template>
  <BaseLayout>
    <div class="container mx-auto px-4 py-6">
      <div class="max-w-2xl mx-auto">
        <div v-if="successMessage" class="mb-3 p-3 bg-green-50 border border-green-200 text-green-700 rounded text-sm">
          {{ successMessage }}
        </div>
        <div v-if="errorMessage" class="mb-3 p-3 bg-red-50 border border-red-200 text-red-700 rounded text-sm">
          {{ errorMessage }}
        </div>
        <PartnerForm :partner @submit="createPartner" />
      </div>
    </div>
  </BaseLayout>
</template>

<route lang="yaml">
name: partners.create
meta:
  title: Partner create
  roles:
   - admin
   - manager
</route>