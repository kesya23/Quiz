<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::orderByDesc('lay_id')->get();

        return view('layanan.index', compact('layanan'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        Layanan::create($this->validated($request));

        return redirect()->route('layanan.index')
            ->with('success', 'Data layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($this->validated($request));

        return redirect()->route('layanan.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->transaksi()->exists()) {
            return redirect()->route('layanan.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah dipakai pada transaksi.');
        }

        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('success', 'Data layanan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'lay_jenis' => ['required', 'max:100'],
            'lay_harga' => ['required', 'integer', 'min:0'],
        ]);
    }
}
