<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['pelanggan', 'layanan'])
            ->orderByDesc('trans_id')->get();

        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        return view('transaksi.create', $this->formData());
    }

    public function store(Request $request)
    {
        Transaksi::create($this->validated($request));

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi pengeringan berhasil ditambahkan.');
    }

    public function edit(Transaksi $transaksi)
    {
        return view('transaksi.edit', $this->formData() + compact('transaksi'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $transaksi->update($this->validated($request));

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi pengeringan berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi pengeringan berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'pelanggan' => Pelanggan::orderBy('pel_nama')->get(),
            'layanan' => Layanan::orderBy('lay_jenis')->get(),
        ];
    }

    /** Total dihitung di server: harga layanan x berat gabah (kg). */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'trans_id_pelanggan' => ['required', 'exists:tb_pelanggan,pel_id'],
            'trans_id_layanan' => ['required', 'exists:tb_layanan,lay_id'],
            'trans_tgl_masuk' => ['required', 'date'],
            'trans_tgl_selesai' => ['required', 'date', 'after_or_equal:trans_tgl_masuk'],
            'trans_berat' => ['required', 'integer', 'min:1'],
        ]);

        $data['trans_total'] = Layanan::findOrFail($data['trans_id_layanan'])->lay_harga
            * (int) $data['trans_berat'];

        return $data;
    }
}
