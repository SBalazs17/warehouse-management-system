<script setup>
import BaseHeader from '@components/layout/BaseHeader.vue'
import BaseSubNav from '@components/layout/BaseSubNav.vue'
import BaseMessage from '@components/layout/BaseMessage.vue'
import BaseFooter from '@components/layout/BaseFooter.vue'
import { useRoute } from 'vue-router'
import { computed } from 'vue'

const route = useRoute()
const isError = computed(() => route.path === '/')
</script>

<template>
  <div class="flex min-h-screen w-full flex-col overflow-x-hidden bg-gray-100">
    <BaseHeader />
    <BaseSubNav />
    <main class="min-w-0 flex-1 px-4 py-4 md:px-8 md:py-6 xl:px-16">
      <BaseMessage v-if="!isError" />
      <slot />
    </main>
    <BaseFooter />
  </div>
</template>