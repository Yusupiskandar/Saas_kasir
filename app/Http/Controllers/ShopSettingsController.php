<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopSettingsController extends Controller
{
    /**
     * Show the shop settings form.
     */
    public function edit()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya Admin Toko yang dapat mengakses Pengaturan Toko.');
        }

        $shop = Auth::user()->shop;

        if (!$shop) {
            abort(404, 'Toko tidak ditemukan.');
        }

        return view('settings.edit', compact('shop'));
    }

    /**
     * Update the shop settings.
     */
    public function update(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya Admin Toko yang dapat mengubah Pengaturan Toko.');
        }

        $shop = Auth::user()->shop;

        if (!$shop) {
            abort(404, 'Toko tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'ppn' => 'required|integer|min:0|max:100',
        ]);

        $shop->update($validated);

        return redirect()->route('settings.edit')->with('success', 'Pengaturan toko berhasil diperbarui.');
    }
}
