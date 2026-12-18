<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DeliveryManagementController extends Controller
{
    public function index()
    {
        $ordersByStatus = DB::table('orders')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $driversByStatus = DB::table('drivers')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $metrics = [
            'lifetime_sales' => DB::table('orders')->sum('order_value'),
            'revenue_earned' => DB::table('orders')->where('status', 'done')->sum('delivery_fee'),
            'driver_earnings' => DB::table('orders')->where('status', 'done')->sum('driver_earning'),
            'cod_pending' => DB::table('drivers')->sum('cod_balance'),
            'orders_received' => DB::table('orders')->count(),
            'orders_done' => (int) ($ordersByStatus['done'] ?? 0),
            'orders_in_progress' => (int) ($ordersByStatus['in_progress'] ?? 0),
            'orders_canceled' => (int) ($ordersByStatus['canceled'] ?? 0),
        ];

        $orders = DB::table('orders')
            ->join('clients', 'orders.client_id', '=', 'clients.id')
            ->join('brands', 'orders.brand_id', '=', 'brands.id')
            ->join('branches', 'orders.branch_id', '=', 'branches.id')
            ->leftJoin('drivers', 'orders.driver_id', '=', 'drivers.id')
            ->leftJoin('zones', 'orders.zone_id', '=', 'zones.id')
            ->select(
                'orders.*',
                'clients.company_name',
                'brands.name as brand_name',
                'branches.name as branch_name',
                'drivers.name as driver_name',
                'zones.name as zone_name'
            )
            ->latest('orders.created_at')
            ->limit(12)
            ->get();

        $drivers = DB::table('drivers')
            ->leftJoin('zones', 'drivers.zone_id', '=', 'zones.id')
            ->leftJoin('vehicles', 'drivers.id', '=', 'vehicles.driver_id')
            ->select('drivers.*', 'zones.name as zone_name', 'vehicles.plate_number', 'vehicles.type as vehicle_type')
            ->orderBy('drivers.status')
            ->get();

        $topAreas = DB::table('orders')
            ->leftJoin('zones', 'orders.zone_id', '=', 'zones.id')
            ->select(DB::raw('coalesce(zones.name, "Unmapped") as zone_name'), DB::raw('count(*) as orders_count'), DB::raw('sum(order_value) as sales'))
            ->groupBy('zone_name')
            ->orderByDesc('orders_count')
            ->get();

        $topOutlets = DB::table('orders')
            ->join('branches', 'orders.branch_id', '=', 'branches.id')
            ->select('branches.name', DB::raw('count(*) as orders_count'), DB::raw('sum(order_value) as sales'))
            ->groupBy('branches.name')
            ->orderByDesc('orders_count')
            ->get();

        $paymentBreakdown = DB::table('orders')
            ->select('payment_method', DB::raw('count(*) as orders_count'), DB::raw('sum(order_value) as sales'))
            ->groupBy('payment_method')
            ->orderByDesc('orders_count')
            ->get();

        $codDrivers = DB::table('drivers')
            ->where('cod_enabled', true)
            ->orderByDesc('cod_balance')
            ->get();

        $pricingRules = DB::table('pricing_rules')
            ->orderBy('priceable_type')
            ->orderBy('model_type')
            ->get();

        $modules = [
            'Dashboard' => 'Analytics, heatmap, time-series KPIs, payment breakdown, top areas, and export.',
            'Orders' => 'Status board, multi-store aggregation, filters, order cards, trace log, bulk import, and alerts.',
            'Live Tracking' => 'Fleet map, driver status board, zone activity, performance view, and rider popup.',
            'Driver Management' => 'Driver onboarding, profiles, zones, COD permissions, limits, and pricing visibility.',
            'Zones' => 'Service boundaries, city coverage, and zone configuration.',
            'Vehicles' => 'Vehicle assignment, maintenance dates, and operational status.',
            'Client' => 'Company, brand, branch, geography, operations, and merchant pricing setup.',
            'Cashier' => 'COD dashboard, driver balances, threshold checks, clearance, and reconciliation.',
            'Reports' => 'Store, driver, area, order reports, filters, and exports.',
            'Admin/Settings' => 'Roles, workflow transitions, global COD threshold, and alerts.',
            'Profile' => 'User identity, role, user ID, password change, and alert preferences.',
        ];

        return view('dms.dashboard', compact(
            'ordersByStatus',
            'driversByStatus',
            'metrics',
            'orders',
            'drivers',
            'topAreas',
            'topOutlets',
            'paymentBreakdown',
            'codDrivers',
            'pricingRules',
            'modules'
        ));
    }
}
