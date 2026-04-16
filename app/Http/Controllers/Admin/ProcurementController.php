<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class ProcurementController extends Controller
{
    public function index(): View
    {
        $topCategories = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->leftJoin('order_items as oi', 'oi.product_id', '=', 'p.id')
            ->selectRaw('COALESCE(c.name, "Uncategorized") as category_name, COALESCE(SUM(oi.quantity),0) as ordered_qty')
            ->groupBy('category_name')
            ->orderByDesc('ordered_qty')
            ->limit(3)
            ->get();

        $suppliers = collect([
            ['name' => 'Verdant Valley Wholesalers', 'location' => 'Oregon, USA', 'fulfillment' => 98],
            ['name' => 'Terra Flora Nurseries', 'location' => 'Chiang Mai, TH', 'fulfillment' => 84],
            ['name' => 'Rooted Roots Co.', 'location' => 'Amsterdam, NL', 'fulfillment' => 92],
        ]);

        return view('admin.procurement.index', compact('topCategories', 'suppliers'));
    }
}

