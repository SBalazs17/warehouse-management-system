<script setup>
import { computed } from 'vue'
import BaseLayout from '@/layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs'

const authStore = useAuthStore()
const user = computed(() => authStore.user)

const roleLabels = {
  admin: 'Administrator',
  manager: 'Manager',
  warehouse_manager: 'Warehouse Manager',
  worker: 'Worker'
}

const roleLabel = computed(() => {
  if (!user.value) return ''
  return roleLabels[user.value.role] ?? user.value.role
})
</script>

<template>
  <BaseLayout>
    <div class="max-w-2xl">
      <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>

      <div v-if="user" class="mt-6 rounded-lg border border-gray-200 bg-white p-6">
        <div class="flex items-center gap-4">
          <span class="flex h-16 w-16 items-center justify-center rounded-full bg-sky-700 text-xl font-semibold text-white">
            {{ user.name.charAt(0).toUpperCase() }}
          </span>
          <div>
            <p class="text-lg font-semibold text-gray-800">{{ user.name }}</p>
            <p class="text-sm text-gray-500">{{ user.email }}</p>
          </div>
        </div>

        <dl class="mt-6 divide-y divide-gray-100">
          <div class="flex justify-between py-3">
            <dt class="text-sm text-gray-500">Name</dt>
            <dd class="text-sm font-medium text-gray-800">{{ user.name }}</dd>
          </div>
          <div class="flex justify-between py-3">
            <dt class="text-sm text-gray-500">Email</dt>
            <dd class="text-sm font-medium text-gray-800">{{ user.email }}</dd>
          </div>
          <div class="flex justify-between py-3">
            <dt class="text-sm text-gray-500">Role</dt>
            <dd class="text-sm font-medium text-gray-800">{{ roleLabel }}</dd>
          </div>
        </dl>
      </div>

      <p v-else class="mt-6 text-gray-500">Loading profile...</p>
    </div>
  </BaseLayout>
</template>