<script setup>
const title = import.meta.env.VITE_APP_NAME
const currentYear = new Date().getFullYear()
</script>

<template>
  <footer class="border-t border-gray-200 bg-white">
    <div
      class="flex flex-wrap items-center justify-center gap-x-1.5 px-4 py-2 text-xs text-gray-400 sm:justify-between sm:gap-2 sm:py-4 sm:text-sm sm:text-gray-500"
    >
      <p>&copy; {{ currentYear }} {{ title }}</p>
      <span class="sm:hidden">&middot;</span>
      <p>Warehouse Management System</p>
    </div>
  </footer>
</template>