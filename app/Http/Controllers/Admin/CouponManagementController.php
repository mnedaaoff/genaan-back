<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CouponManagementController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $coupons = DB::table('coupons')
            ->when($q !== '', fn ($query) => $query->where('code', 'like', "%{$q}%"))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.coupons.index', compact('coupons', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'type' => ['required', 'in:percent,fixed'],
            'value' => ['required', 'numeric', 'min:0'],
            'min_order' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ]);

        DB::table('coupons')->insert([
            'code' => strtoupper($data['code']),
            'type' => $data['type'],
            'value' => $data['value'],
            'min_order' => $data['min_order'] ?? null,
            'usage_limit' => $data['usage_limit'] ?? null,
            'used_count' => 0,
            'is_active' => true,
            'expires_at' => $data['expires_at'] ?? null,
            'updated_at' => now(),
        ]);

        return back()->with('status', 'Coupon created.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $coupon = DB::table('coupons')->where('id', $id)->first();
        if ($coupon !== null) {
            DB::table('coupons')->where('id', $id)->update([
                'is_active' => ! (bool) $coupon->is_active,
                'updated_at' => now(),
            ]);
        }

        return back()->with('status', 'Coupon status updated.');
    }

    public function destroy(int $id): RedirectResponse
    {
        DB::table('coupons')->where('id', $id)->delete();

        return back()->with('status', 'Coupon deleted.');
    }
}

