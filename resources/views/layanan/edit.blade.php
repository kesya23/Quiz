@extends('layouts.dashboard')

@section('title', 'Edit Layanan')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Layanan</h2>
        <p class="text-secondary mb-0">Perbarui data layanan.</p>
    </div>

    @include('partials.alerts')

    <div class="row">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('layanan.update', $layanan) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="lay_jenis" class="form-label">Jenis Layanan</label>
                            <input type="text" class="form-control @error('lay_jenis') is-invalid @enderror" id="lay_jenis" name="lay_jenis" value="{{ old('lay_jenis', $layanan->lay_jenis) }}">
                            @error('lay_jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="lay_harga" class="form-label">Harga per Kg (Rp)</label>
                            <input type="number" class="form-control @error('lay_harga') is-invalid @enderror" id="lay_harga" name="lay_harga" value="{{ old('lay_harga', $layanan->lay_harga) }}" min="0">
                            @error('lay_harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-floppy me-1"></i> Update
                            </button>
                            <a href="{{ route('layanan.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
