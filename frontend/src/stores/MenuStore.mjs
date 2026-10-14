import { defineStore, acceptHMRUpdate } from 'pinia'
import { ref } from 'vue'

export const useMenuStore = defineStore('MenuStore', () => {
  const activeMenuKey = ref(null)
  const isMobileMenuOpen = ref(false)

  function setActiveMenu(key) {
    activeMenuKey.value = key
  }

  function toggleMobileMenu() {
    isMobileMenuOpen.value = !isMobileMenuOpen.value
  }

  function closeMobileMenu() {
    isMobileMenuOpen.value = false
  }

  return { activeMenuKey, isMobileMenuOpen, setActiveMenu, toggleMobileMenu, closeMobileMenu }
})

if (import.meta.hot) {
  import.meta.hot.accept(acceptHMRUpdate(useMenuStore, import.meta.hot))
}
