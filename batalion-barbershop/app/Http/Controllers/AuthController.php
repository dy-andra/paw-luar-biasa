<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'tab_token' => ['required', 'string', 'max:100'],
        ]);

        $user = User::where('email', $credentials['email'])
            ->where('is_active', true)
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah, atau akun tidak aktif.',
            ]);
        }

        Cache::put(
            'tab_auth:' . $credentials['tab_token'],
            $user->id,
            now()->addDays(12)
        );

        return redirect()->route('dashboard', [
            'tab_token' => $credentials['tab_token'],
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->attributes->get('tab_token');

        if ($token) {
            Cache::forget('tab_auth:' . $token);
        }

        return redirect()->route('login');
    }
}
