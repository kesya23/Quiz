@extends('layouts.dashboard')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Pengguna</h2>
        <p class="text-secondary mb-0">Perbarui data pengguna.</p>
    </div>

    @include('partials.alerts')

    <div class="row">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('users.update', $user) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="user_name" class="form-label">Username</label>
                            <input type="text" class="form-control @error('user_name') is-invalid @enderror" id="user_name" name="user_name" value="{{ old('user_name', $user->user_name) }}">
                            @error('user_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="user_namalengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('user_namalengkap') is-invalid @enderror" id="user_namalengkap" name="user_namalengkap" value="{{ old('user_namalengkap', $user->user_namalengkap) }}">
                            @error('user_namalengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="user_password" class="form-label">Password</label>
                            <input type="password" class="form-control @error('user_password') is-invalid @enderror" id="user_password" name="user_password" value="">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah password.</div>
                            @error('user_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="user_aktif" name="user_aktif" value="1" @checked(old('user_aktif', $user->user_aktif))>
                            <label class="form-check-label" for="user_aktif">Akun aktif</label>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-floppy me-1"></i> Update
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
