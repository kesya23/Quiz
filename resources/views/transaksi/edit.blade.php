@extends('layouts.dashboard')

@section('title', 'Edit Transaksi')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Transaksi</h2>
        <p class="text-secondary mb-0">Perbarui data transaksi.</p>
    </div>

    @include('partials.alerts')

    <div class="row">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('transaksi.update', $transaksi) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="trans_id_pelanggan" class="form-label">Pelanggan</label>
                            <select class="form-select @error('trans_id_pelanggan') is-invalid @enderror" id="trans_id_pelanggan" name="trans_id_pelanggan">
                                <option value="">-- Pilih --</option>
                                @foreach ($pelanggan as $opt)
                                    <option value="{{ $opt->pel_id }}" @selected((string) $opt->pel_id === (string) old('trans_id_pelanggan', $transaksi->trans_id_pelanggan))>{{ $opt->pel_nama }}</option>
                                @endforeach
                            </select>
                            @error('trans_id_pelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="trans_id_layanan" class="form-label">Jenis Layanan</label>
                            <select class="form-select @error('trans_id_layanan') is-invalid @enderror" id="trans_id_layanan" name="trans_id_layanan">
                                <option value="">-- Pilih --</option>
                                @foreach ($layanan as $opt)
                                    <option value="{{ $opt->lay_id }}" data-harga="{{ $opt->lay_harga }}" @selected((string) $opt->lay_id === (string) old('trans_id_layanan', $transaksi->trans_id_layanan))>{{ $opt->lay_jenis }} - Rp {{ number_format($opt->lay_harga, 0, ',', '.') }}</option>
                                @endforeach
                            </select>
                            @error('trans_id_layanan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="trans_tgl_masuk" class="form-label">Tanggal Masuk</label>
                            <input type="date" class="form-control @error('trans_tgl_masuk') is-invalid @enderror" id="trans_tgl_masuk" name="trans_tgl_masuk" value="{{ old('trans_tgl_masuk', $transaksi->trans_tgl_masuk->format('Y-m-d')) }}">
                            @error('trans_tgl_masuk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="trans_tgl_selesai" class="form-label">Tanggal Selesai</label>
                            <input type="date" class="form-control @error('trans_tgl_selesai') is-invalid @enderror" id="trans_tgl_selesai" name="trans_tgl_selesai" value="{{ old('trans_tgl_selesai', $transaksi->trans_tgl_selesai->format('Y-m-d')) }}">
                            @error('trans_tgl_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="trans_berat" class="form-label">Berat Gabah (Kg)</label>
                            <input type="number" class="form-control @error('trans_berat') is-invalid @enderror" id="trans_berat" name="trans_berat" value="{{ old('trans_berat', $transaksi->trans_berat) }}" min="1">
                            @error('trans_berat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="alert alert-light border mb-4">
                            Total pembayaran: <strong id="total-preview">Rp 0</strong>
                            <div class="form-text mb-0">Dihitung otomatis: harga layanan &times; berat gabah (kg).</div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-floppy me-1"></i> Update
                            </button>
                            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const layanan = document.getElementById('trans_id_layanan');
            const berat = document.getElementById('trans_berat');
            const total = document.getElementById('total-preview');

            function hitung() {
                const harga = parseInt(layanan.selectedOptions[0]?.dataset.harga || 0, 10);
                const jumlah = parseInt(berat.value || 0, 10);
                total.textContent = 'Rp ' + (harga * jumlah).toLocaleString('id-ID');
            }

            layanan.addEventListener('change', hitung);
            berat.addEventListener('input', hitung);
            hitung();
        })();
    </script>
@endpush
