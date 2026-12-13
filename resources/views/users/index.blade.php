@extends('layouts.dashboard')

@section('title', 'Pengguna')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Pengguna</h2>
            <p class="text-secondary mb-0">Daftar akun yang dapat login ke sistem.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary align-self-start">
            <i class="bi bi-person-plus me-1"></i> Input Pengguna
        </a>
    </div>

    @include('partials.alerts')

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>NO</th>
                        <th>USERNAME</th>
                        <th>NAMA LENGKAP</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->user_name }}</td>
                            <td>{{ $row->user_namalengkap }}</td>
                            <td><span class="badge text-bg-{{ $row->user_aktif ? 'success' : 'secondary' }}">{{ $row->user_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('users.edit', $row) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('users.destroy', $row) }}" method="post" onsubmit="return confirm('Yakin ingin menghapus data?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
