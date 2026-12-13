@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')
    <div class="row align-items-center g-4 py-lg-5">
        <div class="col-12 col-lg-7">
            <span class="badge text-bg-primary mb-3">Quiz PBWL &middot; Laravel 13</span>
            <h1 class="display-5 fw-bold">Sistem Informasi Jasa Pengeringan Gabah</h1>
            <p class="lead text-secondary">
                Kelola data pelanggan, jenis layanan pengeringan, dan transaksi dalam satu aplikasi
                berbasis Laravel 13 dengan halaman login untuk menjaga keamanan data.
            </p>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-box-arrow-in-right me-1"></i>
                {{ auth()->check() ? 'Buka Dashboard' : 'Login' }}
            </a>
        </div>
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Fitur Sistem</h5>
                    <ol class="text-secondary mb-0">
                        <li class="mb-2">Data pelanggan (tampil, input, edit, hapus).</li>
                        <li class="mb-2">Data jenis layanan pengeringan.</li>
                        <li class="mb-2">Transaksi dengan total otomatis (harga per kg &times; berat gabah).</li>
                        <li>Manajemen pengguna dan login aman.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection
