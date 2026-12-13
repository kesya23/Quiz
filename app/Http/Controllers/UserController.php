<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderByDesc('user_id')->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_name' => ['required', 'max:50', 'unique:tb_users,user_name'],
            'user_password' => ['required', 'min:5', 'max:100'],
            'user_namalengkap' => ['required', 'max:100'],
        ]);
        $data['user_aktif'] = $request->boolean('user_aktif');

        User::create($data);

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'user_name' => [
                'required', 'max:50',
                Rule::unique('tb_users', 'user_name')->ignore($user->user_id, 'user_id'),
            ],
            'user_password' => ['nullable', 'min:5', 'max:100'],
            'user_namalengkap' => ['required', 'max:100'],
        ]);
        $data['user_aktif'] = $request->boolean('user_aktif');

        if ($user->is($request->user()) && ! $data['user_aktif']) {
            return back()->withInput()
                ->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang dipakai.');
        }

        if (blank($data['user_password'])) {
            unset($data['user_password']); // kosong = password tidak diubah
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return redirect()->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil dihapus.');
    }
}
