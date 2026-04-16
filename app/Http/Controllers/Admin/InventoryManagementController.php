<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryManagementController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $items = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->leftJoin('inventory as i', 'i.product_id', '=', 'p.id')
            ->selectRaw('p.id, p.name, p.price, p.is_active, c.name as category_name, COALESCE(SUM(i.quantity),0) as stock_quantity')
            ->when($q !== '', fn ($query) => $query->where('p.name', 'like', "%{$q}%"))
            ->groupBy('p.id', 'p.name', 'p.price', 'p.is_active', 'c.name')
            ->orderByDesc('p.id')
            ->paginate(10)
            ->withQueryString();

        $threshold = (int) (DB::table('settings')->where('key', 'stock_alert_threshold')->value('value') ?? 20);
        $lowStockCount = DB::table('inventory')->where('quantity', '<=', $threshold)->count();
        $inventoryValue = DB::table('inventory as i')
            ->join('products as p', 'p.id', '=', 'i.product_id')
            ->selectRaw('COALESCE(SUM(i.quantity * p.price),0) as total')
            ->value('total');

        return view('admin.inventory.index', [
            'items' => $items,
            'q' => $q,
            'threshold' => $threshold,
            'lowStockCount' => (int) $lowStockCount,
            'inventoryValue' => (float) $inventoryValue,
        ]);
    }
}

