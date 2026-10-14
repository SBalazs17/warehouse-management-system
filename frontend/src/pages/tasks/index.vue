<script setup>
import { ref, computed } from 'vue'
import BaseLayout from '@/layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs'
import WorkerTasks from '@components/tasks/WorkerTasks.vue'
import ManagerTasks from '@components/tasks/ManagerTasks.vue'
import SupervisorTasks from '@components/tasks/SupervisorTasks.vue'

const authStore = useAuthStore()
const role = computed(() => authStore.user?.role ?? null)

const isAdmin = computed(() => role.value === 'admin')

const selectedView = ref('worker')

const roleView = computed(() => {
  switch (role.value) {
    case 'worker':
      return 'worker'
    case 'warehouse_manager':
      return 'manager'
    case 'manager':
      return 'supervisor'
    default:
      return null
  }
})

const activeView = computed(() => (isAdmin.value ? selectedView.value : roleView.value))

const viewOptions = [
  { value: 'worker', label: 'Worker view' },
  { value: 'manager', label: 'Warehouse manager view' },
  { value: 'supervisor', label: 'Supervisor view' }
]
</script>

<template>
  <BaseLayout>
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-800">Tasks</h1>

      <div v-if="isAdmin" class="flex items-center gap-2">
        <label class="text-sm text-gray-500">View as:</label>
        <select
          v-model="selectedView"
          class="rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:border-gray-500 focus:outline-none"
        >
          <option v-for="opt in viewOptions" :key="opt.value" :value="opt.value">
            {{ opt.label }}
          </option>
        </select>
      </div>
    </div>

    <div class="mt-6">
      <WorkerTasks v-if="activeView === 'worker'" />
      <ManagerTasks v-else-if="activeView === 'manager'" />
      <SupervisorTasks v-else-if="activeView === 'supervisor'" />
      <p v-else class="text-gray-500">No task view available for your role.</p>
    </div>
  </BaseLayout>
</template>

<route lang="yaml">
name: tasks.index
meta:
  title: Tasks
</route>