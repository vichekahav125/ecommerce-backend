<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = Admin::where('email', $validated['email'])->first();
        if (!$admin || !Hash::check($validated['password'], $admin->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        session()->put('admin_id', $admin->id);
        session()->put('admin_name', $admin->name);
        session()->put('admin_email', $admin->email);

        if (! $admin->api_token) {
            $this->issueToken($admin);
            $admin->refresh();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'token' => $admin->api_token,
                'message' => 'Logged in',
                'redirect' => '/admin/dashboard',
                'admin' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                ],
            ]);
        }

        return redirect('/admin/dashboard');
    }

    private function issueToken(Admin $admin): string
    {
        $raw = Str::random(60);

        $admin->forceFill([
            'api_token' => hash('sha256', $raw),
        ])->save();

        return $raw;
    }
}
