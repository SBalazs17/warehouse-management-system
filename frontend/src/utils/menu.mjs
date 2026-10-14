import { computed } from 'vue'
import { useAuthStore } from '@stores/AuthStore.mjs'

const ALL = ['admin', 'manager', 'warehouse_manager', 'worker']

export const menu = [
  {
    key: 'warehouse',
    label: 'Warehouse',
    roles: ALL,
    groups: [
      {
        label: 'Products',
        children: [
          { label: 'Product List', to: '/products', roles: ALL },
          { label: 'Categories', to: '/categories', roles: ALL },
          { label: 'Stock Alerts', to: '/stock_alerts', roles: ['admin', 'manager', 'warehouse_manager'] }
        ]
      },
      {
        label: 'Locations / Map',
        children: [
          { label: 'Storage Bins', to: '/locations', roles: ALL },
          { label: 'Inventories', to: '/inventories', roles: ALL}
        ]
      }
    ]
  },
  {
    key: 'tasks',
    label: 'Tasks',
    roles: ['admin', 'manager', 'warehouse_manager', 'worker'],
    groups: [
      {
        label: 'Operations',
        children: [
          { label: 'Tasks', to: '/tasks', roles: ['admin', 'warehouse_manager', 'worker'] },
          { label: 'Putaway', to: '/tasks/putaway', roles: ['admin', 'warehouse_manager', 'worker'] },
          { label: 'Picking', to: '/tasks/picking', roles: ['admin', 'warehouse_manager', 'worker'] },
          { label: 'Transfer', to: '/tasks/transfer', roles: ['admin', 'warehouse_manager', 'worker'] },
          { label: 'Movement History', to: '/stock_movements', roles: ALL }
        ]
      }
    ]
  },
  {
    key: 'orders',
    label: 'Orders',
    roles: ['admin', 'manager', 'warehouse_manager', 'worker'],
    groups: [
      {
        label: 'Orders',
        children: [
          { label: 'Manage Orders', to: '/orders', roles: ALL }
        ]
      }
    ]
  },
  {
    key: 'partners',
    label: 'Partners',
    roles: ['admin', 'manager', 'warehouse_manager'],
    groups: [
      {
        label: 'Partners',
        children: [
          { label: 'Manage Partners', to: '/partners', roles: ['admin', 'manager', 'warehouse_manager'] }
        ]
      }
    ]
  },
  {
    key: 'activity',
    label: 'Activity Log',
    roles: ['admin', 'manager', 'warehouse_manager'],
    groups: [
      {
        label: 'Activity Log',
        children: [
          { label: 'Activity Log', to: '/activity-logs', roles: ['admin', 'manager', 'warehouse_manager'] }
        ]
      }
    ]
  }
]

export function useMenu() {
  const authStore = useAuthStore()

  const role = computed(() => authStore.user?.role ?? null)

  const visibleMenus = computed(() => {
    if (!role.value) return []

    return menu
      .filter((item) => item.roles.includes(role.value))
      .map((item) => ({
        ...item,
        groups: item.groups
          .map((group) => ({
            ...group,
            children: group.children.filter((child) => child.roles.includes(role.value))
          }))
          .filter((group) => group.children.length > 0)
      }))
      .filter((item) => item.groups.length > 0)
  })

  return { visibleMenus, role }
}

export function findMenuKey(path) {
  const found = menu.find((item) =>
    item.groups.some((group) =>
      group.children.some((child) => path === child.to || path.startsWith(child.to + '/'))
    )
  )
  return found ? found.key : null
}