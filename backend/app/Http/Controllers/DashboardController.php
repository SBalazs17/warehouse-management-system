<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Location;
use App\Models\Order;
use App\Models\Partner;
use App\Models\Product;
use App\Models\StockAlert;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'worker') {
            return $this->workerDashboard($user);
        }

        $warehouses = Warehouse::all();
        $capacityData = [];

        $warehouseController = new WarehouseController();

        foreach ($warehouses as $warehouse) {
            $capacityResponse = $warehouseController->capacity($warehouse)->getData();

            $capacityData[] = [
                'id' => $warehouse->id,
                'name' => $warehouse->name,
                'zones' => $capacityResponse->zones
            ];
        }

        return response()->json([
            'orders' => [
                'total' => Order::count(),
                'pending' => Order::where('status', 'pending')->count(),
                'picking' => Order::where('status', 'picking')->count(),
                'done' => Order::where('status', 'done')->count(),
            ],
            'stock_movements' => [
                'total' => StockMovement::count(),
                'today' => StockMovement::whereDate('created_at', today())->count(),
            ],
            'products' => [
                'total' => Product::count(),
            ],
            'partners' => [
                'active' => Partner::where('is_active', true)->count(),
            ],
            'recent_orders' => Order::with('partner')
                ->latest()
                ->take(5)
                ->get(),
            'recent_stock_movements' => StockMovement::with('partner')
                ->latest()
                ->take(5)
                ->get(),
            'recent_stock_alerts' => StockAlert::with('product')
                ->where('is_resolved', false)
                ->latest()
                ->take(5)
                ->get(),
            'warehouse_capacity' => $capacityData,
            'top_products' => Product::withSum('orderItems', 'quantity')
                ->orderByDesc('order_items_sum_quantity')
                ->take(5)
                ->get(),
            'top_partners' => Partner::query()
                ->select('partners.id', 'partners.name')
                ->selectRaw('SUM(order_items.quantity * order_items.unit_price) as total_revenue')
                ->join('orders', 'orders.partner_id', '=', 'partners.id')
                ->join('order_items', 'order_items.order_id', '=', 'orders.id')
                ->where('partners.type', 'customer')
                ->where('orders.status', 'done')
                ->groupBy('partners.id', 'partners.name')
                ->orderByDesc('total_revenue')
                ->take(5)
                ->get(),
            'top_locations' => Location::query()
                ->with('warehouse')
                ->withSum('inventories', 'quantity')
                ->orderByDesc('inventories_sum_quantity')
                ->take(5)
                ->get(),
            'recent_storage_bins' => Location::with('warehouse')
                ->latest('updated_at')
                ->take(5)
                ->get(),
            'recent_activities' => ActivityLog::with('user')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    private function workerDashboard($user)
    {
        $warehouseId = $user->warehouse_id;

        $pickingCount = Order::where('status', 'picking')
            ->whereHas('orderItems.inventory', function ($query) use ($warehouseId) {
                $query->where('warehouse_id', $warehouseId);
            })
            ->count();

        $putawayCount = StockMovement::where('type', 'inbound')
            ->where('target_warehouse_id', $warehouseId)
            ->count();

        $pickingOrders = Order::with(['partner'])
            ->where('status', 'picking')
            ->whereHas('orderItems.inventory', function ($query) use ($warehouseId) {
                $query->where('warehouse_id', $warehouseId);
            })
            ->latest('updated_at')
            ->take(5)
            ->get();

        $lowStockProducts = DB::table('inventories')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.warehouse_id', $warehouseId)
            ->whereColumn('inventories.quantity', '<=', 'products.min_stock')
            ->select('products.name', 'inventories.quantity', 'products.min_stock')
            ->take(5)
            ->get();

        $myRecentActivities = ActivityLog::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'picking_count' => $pickingCount,
            'putaway_count' => $putawayCount,
            'picking_orders' => $pickingOrders,
            'low_stock_products' => $lowStockProducts,
            'my_recent_activities' => $myRecentActivities,
        ]);
    }
}
