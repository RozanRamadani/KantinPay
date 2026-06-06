<?php

namespace App\Http\Middleware;

use App\Models\Vendor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVendorAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $vendorId = $request->session()->get('vendor_id');

        if (! $vendorId || ! Vendor::query()->whereKey($vendorId)->exists()) {
            return redirect()->route('vendor.login')->with('status', 'Silakan login sebagai vendor terlebih dahulu.');
        }

        return $next($request);
    }
}
