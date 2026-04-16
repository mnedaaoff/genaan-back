<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Analytics Blade page — used by admin.analytics.index route.
     */
    public function index(Request $request): View
    {
        $totalRevenue  = (float)  (DB::table('orders')->where('payment_status', 'paid')->sum('total') ?? 0);
        $totalOrders   = (int)    DB::table('orders')->count();
        $totalProducts = (int)    DB::table('products')->count();
        $totalCustomers = (int)   DB::table('users')->where('is_admin', false)->count();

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

        return view('admin.analytics.index', compact(
            'totalRevenue',
            'totalOrders',
            'totalProducts',
            'totalCustomers',
            'salesChart',
            'topProducts',
            'salesByType',
            'activityLogs'
        ));
    }

    /**
     * JSON – full dashboard summary (used by API / JS consumers).
     */
    public function dashboard(Request $request): JsonResponse
    {
        $period = $request->query('period', 'monthly');
        $format = match ($period) {
            'daily'  => '%Y-%m-%d',
            'weekly' => '%x-W%v',
            default  => '%Y-%m',
        };

        $totalRevenue           = (float) (DB::table('orders')->where('payment_status', 'paid')->sum('total') ?? 0);
        $totalOrders            = (int)   DB::table('orders')->count();
        $totalProducts          = (int)   DB::table('products')->count();
        $unreadSupportMessages  = (int)   DB::table('messages')->where('sender_type', 'user')->where('is_read', false)->count();

        $salesChart = DB::table('orders')
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as bucket, SUM(total) as amount")
            ->where('payment_status', 'paid')
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        $returnsCount    = (int) DB::table('order_returns')->count();
        $returnsByStatus = DB::table('order_returns')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $topProducts = DB::table('order_items as oi')
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->selectRaw('oi.product_id, p.name, SUM(oi.quantity) as sold_qty')
            ->groupBy('oi.product_id', 'p.name')
            ->orderByDesc('sold_qty')
            ->limit(5)
            ->get();

        $activityLogs = DB::table('activity_logs')
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        return response()->json([
            'cards' => [
                'total_revenue'          => $totalRevenue,
                'total_orders'           => $totalOrders,
                'total_products'         => $totalProducts,
                'unread_support_messages'=> $unreadSupportMessages,
                'returns_count'          => $returnsCount,
            ],
            'sales_chart'      => $salesChart,
            'returns_by_status'=> $returnsByStatus,
            'top_products'     => $topProducts,
            'activity_logs'    => $activityLogs,
        ]);
    }

    /** JSON – product stats by type */
    public function productStats(): JsonResponse
    {
        $stats = DB::table('products')
            ->selectRaw('type, COUNT(*) as total, AVG(price) as avg_price')
            ->groupBy('type')
            ->orderBy('type')
            ->get();

        return response()->json($stats);
    }

    /** JSON – daily sales stats */
    public function salesStats(): JsonResponse
    {
        $stats = DB::table('orders')
            ->selectRaw('DATE(created_at) as day, SUM(total) as amount, COUNT(*) as total_orders')
            ->where('payment_status', 'paid')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return response()->json($stats);
    }

    /** JSON – customer/user stats */
    public function userStats(): JsonResponse
    {
        $totalCustomers      = (int) DB::table('users')->where('is_admin', false)->count();
        $newUsersLast30Days  = (int) DB::table('users')->where('created_at', '>=', now()->subDays(30))->count();
        $topCustomers = DB::table('orders')
            ->selectRaw('customer_id, SUM(total) as spent, COUNT(*) as orders')
            ->whereNotNull('customer_id')
            ->groupBy('customer_id')
            ->orderByDesc('spent')
            ->limit(5)
            ->get();

        return response()->json([
            'total_customers'       => $totalCustomers,
            'new_users_last_30_days'=> $newUsersLast30Days,
            'top_customers'         => $topCustomers,
        ]);
    }

    /** JSON – recent activity logs */
    public function activityLogs(): JsonResponse
    {
        $logs = DB::table('activity_logs')->orderByDesc('id')->limit(20)->get();
        return response()->json($logs);
    }

    /** JSON – returns breakdown by status */
    public function returnsByStatus(): JsonResponse
    {
        $data = DB::table('order_returns')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        return response()->json($data);
    }

    /** JSON – top products by quantity sold */
    public function topProducts(): JsonResponse
    {
        $data = DB::table('order_items as oi')
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->selectRaw('oi.product_id, p.name, SUM(oi.quantity) as sold_qty')
            ->groupBy('oi.product_id', 'p.name')
            ->orderByDesc('sold_qty')
            ->limit(5)
            ->get();
        return response()->json($data);
    }

    /** JSON – count of unread support messages */
    public function unreadSupportMessages(): JsonResponse
    {
        $count = (int) DB::table('messages')->where('sender_type', 'user')->where('is_read', false)->count();
        return response()->json(['count' => $count]);
    }

    /** JSON – total returns count */
    public function returnsCount(): JsonResponse
    {
        return response()->json(['count' => (int) DB::table('order_returns')->count()]);
    }

    /** JSON – sales chart data (alias for salesStats with flexible period) */
    public function salesChart(Request $request): JsonResponse
    {
        return $this->dashboard($request);
    }
}
