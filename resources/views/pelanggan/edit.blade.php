@extends('layouts.dashboard')

@section('title', 'Edit Pelanggan')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Pelanggan</h2>
        <p class="text-secondary mb-0">Perbarui data pelanggan.</p>
    </div>

    @include('partials.alerts')

    <div class="row">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('pelanggan.update', $pelanggan) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="pel_nama" class="form-label">Nama</label>
                            <input type="text" class="form-control @error('pel_nama') is-invalid @enderror" id="pel_nama" name="pel_nama" value="{{ old('pel_nama', $pelanggan->pel_nama) }}">
                            @error('pel_nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="pel_alamat" class="form-label">Alamat</label>
                            <textarea class="form-control @error('pel_alamat') is-invalid @enderror" id="pel_alamat" name="pel_alamat" rows="4">{{ old('pel_alamat', $pelanggan->pel_alamat) }}</textarea>
                            @error('pel_alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="pel_hp" class="form-label">No. HP</label>
                            <input type="text" class="form-control @error('pel_hp') is-invalid @enderror" id="pel_hp" name="pel_hp" value="{{ old('pel_hp', $pelanggan->pel_hp) }}">
                            @error('pel_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-floppy me-1"></i> Update
                            </button>
                            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
