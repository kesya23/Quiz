@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Dashboard</h2>
    </div>

    <div class="alert alert-primary d-flex align-items-center" role="alert">
        <i class="bi bi-info-circle-fill fs-4 me-3"></i>
        <div>Selamat datang, {{ auth()->user()->user_namalengkap }}, di Sistem Informasi Jasa Pengeringan Gabah.</div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([
            ['Transaksi', $jumlahTransaksi, 'receipt', 'primary'],
            ['Pelanggan', $jumlahPelanggan, 'people', 'success'],
            ['Layanan', $jumlahLayanan, 'box-seam', 'warning'],
            ['Pengguna', $jumlahUser, 'person-gear', 'secondary'],
        ] as [$label, $jumlah, $icon, $warna])
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-{{ $icon }} fs-1 text-{{ $warna }}"></i>
                        <div>
                            <div class="text-secondary small">{{ $label }}</div>
                            <div class="fs-3 fw-bold">{{ $jumlah }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="text-secondary small">Total Nilai Transaksi</div>
            <div class="fs-3 fw-bold text-primary">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">Transaksi Terbaru</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Tgl Masuk</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksiTerbaru as $row)
                        <tr>
                            <td>{{ $row->pelanggan?->pel_nama }}</td>
                            <td>{{ $row->layanan?->lay_jenis }}</td>
                            <td>{{ $row->trans_tgl_masuk->format('d-m-Y') }}</td>
                            <td class="text-end">Rp {{ number_format($row->trans_total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
