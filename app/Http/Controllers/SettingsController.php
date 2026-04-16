<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $settings = Setting::query()->orderBy('key')->get();

        return response()->json($settings);
    }

    public function upsert(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.key' => ['required', 'string', 'max:150'],
            'items.*.value' => ['nullable'],
            'items.*.type' => ['nullable', 'in:string,int,bool,json'],
        ]);

        foreach ($data['items'] as $item) {
            Setting::query()->updateOrCreate(
                ['key' => $item['key']],
                [
                    'value' => is_scalar($item['value'] ?? null) ? (string) ($item['value'] ?? '') : json_encode($item['value']),
                    'type' => $item['type'] ?? 'string',
                    'updated_at' => now(),
                ]
            );
        }

        return response()->json(['message' => 'Settings updated.']);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();
        if (! $user || ! Hash::check($data['current_password'], (string) $user->password)) {
            return response()->json(['message' => 'Current password is incorrect.'], 422);
        }

        $user->update([
            'password' => Hash::make($data['new_password']),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Password changed successfully.']);
    }

    public function createSubAdmin(Request $request): JsonResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $subAdmin = User::query()->create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'] ?? null,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'provider' => 'email',
            'is_admin' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $roleId = \DB::table('roles')->where('name', 'sub_admin')->value('id')
            ?? \DB::table('roles')->insertGetId(['name' => 'sub_admin']);
        \DB::table('user_roles')->updateOrInsert(['user_id' => $subAdmin->id, 'role_id' => $roleId]);

        return response()->json($subAdmin, 201);
    }
}

