<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useMenuStore } from '@stores/MenuStore.mjs'
import { useMenu } from '@utils/menu.mjs'

const route = useRoute()
const menuStore = useMenuStore()
const { visibleMenus } = useMenu()

const activeGroups = computed(() => {
  const active = visibleMenus.value.find((item) => item.key === menuStore.activeMenuKey)
  return active ? active.groups : []
})

const activeLink = computed(() => {
  let best = ''

  for (const group of activeGroups.value) {
    for (const child of group.children) {
      const matches = route.path === child.to || route.path.startsWith(child.to + '/')

      if (matches && child.to.length > best.length) {
        best = child.to
      }
    }
  }

  return best
})
</script>

<template>
  <div v-if="activeGroups.length > 0" class="hidden border-b border-gray-200 bg-white lg:block">
    <nav class="flex items-center gap-1 overflow-x-auto px-4 py-2">
      <template v-for="(group, index) in activeGroups" :key="group.label">
        <span v-if="index > 0" class="mx-3 h-5 w-px shrink-0 bg-gray-300"></span>

        <RouterLink
          v-for="child in group.children"
          :key="child.to"
          :to="child.to"
          class="shrink-0 whitespace-nowrap rounded-md px-3 py-1.5 text-sm"
          :class="
            activeLink === child.to
              ? 'bg-sky-700 text-white'
              : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'
          "
        >
          {{ child.label }}
        </RouterLink>
      </template>
    </nav>
  </div>
</template>