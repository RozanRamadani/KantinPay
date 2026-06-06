<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VendorAuthController extends Controller
{
    public function create(): View
    {
        return view('vendor.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $vendor = Vendor::query()
            ->where('email', $credentials['email'])
            ->where('is_active', true)
            ->first();

        if (! $vendor || ! Hash::check($credentials['password'], $vendor->password)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password vendor tidak cocok.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('vendor_id', $vendor->id);

        return redirect()->route('vendor.dashboard')->with('status', 'Login vendor berhasil.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget('vendor_id');
        $request->session()->regenerateToken();

        return redirect()->route('vendor.login')->with('status', 'Anda sudah logout.');
    }
}
