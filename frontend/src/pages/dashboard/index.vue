<script setup>
import BaseLayout from '@/layouts/BaseLayout.vue';
import DashboardStats from '@components/dashboard/DashboardStats.vue';
import RecentOrders from '@components/dashboard/RecentOrders.vue';
import RecentStockMovements from '@components/dashboard/RecentStockMovements.vue';
import RecentStockAlerts from '@components/dashboard/RecentStockAlerts.vue';
import WarehouseCapacity from '@components/dashboard/WarehouseCapacity.vue';
import TopProductsChart from '@components/dashboard/TopProductsChart.vue';
import TopPartnersChart from '@components/dashboard/TopPartnersChart.vue';
import TopLocationsChart from '@components/dashboard/TopLocationsChart.vue';
import RecentStorageBins from '@components/dashboard/RecentStorageBins.vue';
import RecentActivities from '@components/dashboard/RecentActivities.vue';
import WorkerStats from '@components/dashboard/WorkerStats.vue';
import WorkerPickingList from '@components/dashboard/WorkerPickingList.vue';
import WorkerLowStock from '@components/dashboard/WorkerLowStock.vue';
import { onMounted, ref } from 'vue';
import { useDashboardStore } from '@stores/DashboardStore.mjs';
import { useAuthStore } from '@stores/AuthStore.mjs';

const authStore = useAuthStore()
const dashboardStore = useDashboardStore()
const isLoading = ref(true)
const isWorker = authStore.user?.role === 'worker'
const isWarehouseManager = authStore.user?.role === 'warehouse_manager'
const isManager = authStore.user?.role === 'manager'
const isAdmin = authStore.user?.role === 'admin'

onMounted(async () => {
  await dashboardStore.getDashboard()
  isLoading.value = false
})
</script>

<template>
  <BaseLayout>
    <div class="container mx-auto px-4 py-6">
      <h1>Dashboard</h1>
      <div v-if="isLoading" class="text-slate-500 py-12 text-center font-medium animate-pulse">
        Loading data, please wait
      </div>
      <div v-else-if="dashboardStore.dashboard">

        <template v-if="isWorker">
          <WorkerStats :dashboard="dashboardStore.dashboard" />
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <WorkerPickingList :orders="dashboardStore.dashboard.picking_orders" />
            <WorkerLowStock :products="dashboardStore.dashboard.low_stock_products" />
            <RecentActivities :activities="dashboardStore.dashboard.my_recent_activities" />
          </div>
        </template>

        <template v-else-if="isManager || isWarehouseManager">
          <DashboardStats :dashboard="dashboardStore.dashboard" />
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6 items-start">
            <TopProductsChart :products="dashboardStore.dashboard.top_products" />
            <TopPartnersChart :partners="dashboardStore.dashboard.top_partners" />
            <TopLocationsChart :locations="dashboardStore.dashboard.top_locations" />
          </div>
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6 items-start">
            <RecentOrders :orders="dashboardStore.dashboard.recent_orders" />
            <WarehouseCapacity :warehouses="dashboardStore.dashboard.warehouse_capacity" />
            <RecentStockMovements :movements="dashboardStore.dashboard.recent_stock_movements" />
          </div>
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6 items-start">
            <RecentStockAlerts :stockAlerts="dashboardStore.dashboard.recent_stock_alerts" />
            <RecentStorageBins :bins="dashboardStore.dashboard.recent_storage_bins" />
          </div>
        </template>

        <template v-else-if="isAdmin">
          <DashboardStats :dashboard="dashboardStore.dashboard" />
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6 items-start">
            <TopProductsChart :products="dashboardStore.dashboard.top_products" />
            <TopPartnersChart :partners="dashboardStore.dashboard.top_partners" />
            <TopLocationsChart :locations="dashboardStore.dashboard.top_locations" />
          </div>
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6 items-start">
            <RecentOrders :orders="dashboardStore.dashboard.recent_orders" />
            <WarehouseCapacity :warehouses="dashboardStore.dashboard.warehouse_capacity" />
            <RecentStockMovements :movements="dashboardStore.dashboard.recent_stock_movements" />
          </div>
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6 items-start">
            <RecentStockAlerts :stockAlerts="dashboardStore.dashboard.recent_stock_alerts" />
            <RecentStorageBins :bins="dashboardStore.dashboard.recent_storage_bins" />
          </div>
        </template>

      </div>
    </div>
  </BaseLayout>
</template>

<route lang="yaml">
name: dashboard
meta:
  title: Dashboard
</route>