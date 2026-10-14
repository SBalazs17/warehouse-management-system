<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { useMenuStore } from '@stores/MenuStore.mjs'
import { useMenu, findMenuKey } from '@utils/menu.mjs'
import BaseSearch from '@components/layout/BaseSearch.vue'

const title = import.meta.env.VITE_APP_NAME
const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()
const menuStore = useMenuStore()
const { visibleMenus } = useMenu()

const user = computed(() => authStore.user)

const isDropdownOpen = ref(false)
const dropdownRef = ref(null)

const openMobileKey = ref(null)

const activeLink = computed(() => {
  let best = ''

  for (const item of visibleMenus.value) {
    for (const group of item.groups) {
      for (const child of group.children) {
        const matches = route.path === child.to || route.path.startsWith(child.to + '/')

        if (matches && child.to.length > best.length) {
          best = child.to
        }
      }
    }
  }

  return best
})

function selectMenu(item) {
  menuStore.setActiveMenu(item.key)
  const firstChild = item.groups[0]?.children[0]
  if (firstChild) {
    router.push(firstChild.to)
  }
}

function toggleMobileMenu() {
  openMobileKey.value = menuStore.activeMenuKey
  menuStore.toggleMobileMenu()
}

function toggleMobileGroup(key) {
  openMobileKey.value = openMobileKey.value === key ? null : key
}

function toggleDropdown() {
  isDropdownOpen.value = !isDropdownOpen.value
}

function closeDropdown() {
  isDropdownOpen.value = false
}

function handleClickOutside(event) {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
    closeDropdown()
  }
}

function goToProfile() {
  closeDropdown()
  router.push('/me')
}

async function handleLogout() {
  closeDropdown()
  menuStore.closeMobileMenu()
  await authStore.logout()
  router.push('/')
}

watch(
  () => route.path,
  (path) => {
    const key = findMenuKey(path)
    if (key) {
      menuStore.setActiveMenu(key)
    }
    menuStore.closeMobileMenu()
  },
  { immediate: true }
)

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

<template>
  <header class="border-b border-gray-200 bg-white">
    <div class="flex h-16 items-center gap-4 px-4">
      <button
        type="button"
        class="rounded-md p-2 text-gray-600 hover:bg-gray-100 lg:hidden"
        @click="toggleMobileMenu"
      >
        <svg v-if="!menuStore.isMobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg v-else class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
        </svg>
      </button>

      <RouterLink to="/dashboard" class="flex shrink-0 items-center gap-2 text-xl font-semibold text-gray-800">
        {{ title }}
      </RouterLink>

      <nav class="hidden items-center gap-1 lg:flex">
        <button
          v-for="item in visibleMenus"
          :key="item.key"
          type="button"
          class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium"
          :class="
            menuStore.activeMenuKey === item.key
              ? 'bg-sky-700 text-white'
              : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'
          "
          @click="selectMenu(item)"
        >
          {{ item.label }}
        </button>
      </nav>

      <div class="ml-auto flex items-center gap-3">
        <BaseSearch class="xl:block" />

        <div v-if="user" ref="dropdownRef" class="relative">
          <button
            type="button"
            class="flex shrink-0 items-center gap-2 rounded-full p-1 hover:bg-gray-100 xl:pr-3 "
            @click="toggleDropdown"
          >
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-700 text-xs font-semibold text-white">
              {{ user.name.charAt(0).toUpperCase() }}
            </span>
            <span class="hidden whitespace-nowrap text-sm font-medium text-gray-700 xl:inline">{{ user.name }}</span>
          </button>

          <div
            v-if="isDropdownOpen"
            class="absolute right-0 top-full z-50 mt-2 w-56 rounded-lg border border-gray-200 bg-white py-1 shadow-lg"
          >
            <button
              type="button"
              class="w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 "
              @click="goToProfile"
            >
              Profile
            </button>
            <button
              type="button"
              class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 "
              @click="handleLogout"
            >
              Log out
            </button>
          </div>
        </div>
      </div>
    </div>

    <nav v-if="menuStore.isMobileMenuOpen" class="border-t border-gray-200 px-4 py-2 lg:hidden">
      <div v-for="item in visibleMenus" :key="item.key" class="border-b border-gray-100 last:border-b-0">
        <button
          type="button"
          class="flex w-full items-center justify-between py-3 text-left text-sm font-medium text-gray-800"
          @click="toggleMobileGroup(item.key)"
        >
          {{ item.label }}
          <svg
            class="h-4 w-4 text-gray-400 transition-transform"
            :class="{ 'rotate-180': openMobileKey === item.key }"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
          </svg>
        </button>

        <div v-if="openMobileKey === item.key" class="pb-3">
          <div v-for="group in item.groups" :key="group.label" class="mt-1">
            <p v-if="item.groups.length > 1" class="px-3 pb-1 pt-2 text-xs font-medium text-gray-400">
              {{ group.label }}
            </p>
            <RouterLink
              v-for="child in group.children"
              :key="child.to"
              :to="child.to"
              class="block rounded-md px-3 py-2 text-sm"
              :class="
                activeLink === child.to
                  ? 'bg-sky-700 text-white'
                  : 'text-gray-600 hover:bg-gray-100'
              "
              @click="menuStore.closeMobileMenu()"
            >
              {{ child.label }}
            </RouterLink>
          </div>
        </div>
      </div>
    </nav>
  </header>
</template>