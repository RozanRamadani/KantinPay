<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorMenuController extends Controller
{
    public function index(): View
    {
        $vendor = Vendor::query()->findOrFail(session('vendor_id'));

        return view('vendor.menus.index', [
            'vendor' => $vendor,
            'menus' => $vendor->menus()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        $vendor = Vendor::query()->findOrFail(session('vendor_id'));

        return view('vendor.menus.create', [
            'vendor' => $vendor,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $vendor = Vendor::query()->findOrFail(session('vendor_id'));

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:1000'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $vendor->menus()->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'image_url' => $data['image_url'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('vendor.menus.index')->with('status', 'Menu baru berhasil ditambahkan.');

}

}
