<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $vendors = Vendor::query()
            ->with(['menus' => fn ($query) => $query->where('is_active', true)->orderBy('name')])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('home', [
            'vendors' => $vendors,
        ]);
    }

    public function menus(Vendor $vendor): JsonResponse
    {
        $menus = $vendor->menus()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'description', 'price', 'image_url']);

        return response()->json([
            'vendor' => [
                'id' => $vendor->id,
                'name' => $vendor->name,
            ],
            'menus' => $menus,
        ]);
    }
}
