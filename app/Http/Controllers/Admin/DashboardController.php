<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the consolidated admin dashboard.
     */
    public function index(Request $request): View
    {
        // ------------- Standard Dashboard Data -------------
        $cards = [
            'total_revenue'           => (float) (DB::table('orders')->where('payment_status', 'paid')->sum('total') ?? 0),
            'total_orders'            => (int)   DB::table('orders')->count(),
            'total_products'          => (int)   DB::table('products')->count(),
            'total_customers'         => (int)   DB::table('users')->where('is_admin', false)->count(),
            'unread_support_messages' => (int)   DB::table('messages')->where('sender_type', 'user')->where('is_read', false)->count(),
            'returns_count'           => (int)   DB::table('order_returns')->count(),
        ];

        // Status breakdown for quick orders
        $ordersByStatus = DB::table('orders')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentOrders = DB::table('orders')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // ------------- Analytics Data -------------
        // Last 30 days daily revenue chart
        $salesChart = DB::table('orders')
            ->selectRaw("DATE(created_at) as day, SUM(total) as amount")
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // Top 5 products by revenue
        $topProducts = DB::table('order_items as oi')
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->selectRaw('p.name, SUM(oi.quantity) as sold_qty, SUM(oi.quantity * p.price) as revenue')
            ->groupBy('p.id', 'p.name')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        // Product type breakdown
        $salesByType = DB::table('products')
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->orderBy('type')
            ->pluck('total', 'type')
            ->toArray();

        // Recent activity logs
        $activityLogs = DB::table('activity_logs')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'cards',
            'ordersByStatus',
            'recentOrders',
            'salesChart',
            'topProducts',
            'salesByType',
            'activityLogs'
        ));
    }
}
