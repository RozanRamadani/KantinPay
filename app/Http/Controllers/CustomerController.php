<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Storage;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = \App\Models\Customer::latest()->get();
        return view('customers.index', compact('customers'));
    }

    public function createBlob()
    {
        return view('customers.create_blob');
    }

    public function storeBlob(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'provinsi' => 'nullable|string',
            'kota' => 'nullable|string',
            'kecamatan' => 'nullable|string',
            'kodepos' => 'nullable|string',
            'foto' => 'required|string', // base64
        ]);

        \App\Models\Customer::create([
            'nama' => $data['nama'],
            'alamat' => $data['alamat'],
            'provinsi' => $data['provinsi'],
            'kota' => $data['kota'],
            'kecamatan' => $data['kecamatan'],
            'kodepos' => $data['kodepos'],
            'foto_blob' => $data['foto'], // base64 string basically acts as blob
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan (Blob)');
    }

    public function createFile()
    {
        return view('customers.create_file');
    }

    public function storeFile(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'provinsi' => 'nullable|string',
            'kota' => 'nullable|string',
            'kecamatan' => 'nullable|string',
            'kodepos' => 'nullable|string',
            'foto' => 'required|string', // base64
        ]);

        // Convert base64 to file
        $image_parts = explode(";base64,", $data['foto']);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'customer_' . time() . '.png';
        Storage::disk('public')->put("customers/{$fileName}", $image_base64);

        \App\Models\Customer::create([
            'nama' => $data['nama'],
            'alamat' => $data['alamat'],
            'provinsi' => $data['provinsi'],
            'kota' => $data['kota'],
            'kecamatan' => $data['kecamatan'],
            'kodepos' => $data['kodepos'],
            'foto_path' => "customers/{$fileName}",
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan (File)');
    }
}
