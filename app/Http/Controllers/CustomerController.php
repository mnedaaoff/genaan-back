<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min((int) $request->integer('per_page', 20), 100));
        $q = trim((string) $request->query('q', ''));

        $customers = Customer::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($nested) use ($q): void {
                    $nested->where('full_name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json($customers);
    }

    public function show(int $id): JsonResponse
    {
        $customer = Customer::query()->findOrFail($id);
        $orders = DB::table('orders')->where('customer_id', $id)->orderByDesc('id')->get();
        $totalSpent = (float) DB::table('orders')->where('customer_id', $id)->sum('total');
        $complaints = DB::table('support_tickets')->where('customer_id', $id)->orderByDesc('id')->get();
        $referralCode = DB::table('referral_codes')->where('owner_user_id', $customer->user_id)->first();

        return response()->json([
            'customer' => $customer,
            'orders' => $orders,
            'total_spent' => $totalSpent,
            'complaints' => $complaints,
            'referral' => $referralCode,
        ]);
    }
}

