<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** CRUD lengkap pengguna di dashboard admin. */
class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $role = $request->query('role', '');

        $users = User::query()
            ->withCount(['umkms', 'agendas'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%"));
            })
            ->when($role !== '' && array_key_exists($role, User::ROLES), fn ($query) => $query->where('role', $role))
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'sekretaris' THEN 2 WHEN 'tim' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', compact('users', 'q', 'role'));
    }

    public function create()
    {
        return view('admin.users.create', ['user' => new User(['role' => 'user'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = User::create($data);

        return redirect()->route('admin.users')->with('ok', "Pengguna \"{$user->name}\" ({$user->roleLabel()}) berhasil ditambahkan.");
    }

    public function show(User $user)
    {
        $user->load(['umkms' => fn ($q) => $q->with('files')->latest(), 'agendas' => fn ($q) => $q->latest('tanggal')->limit(10)]);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ];

        $data = $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan pengguna lain.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        if ($user->id === $request->user()->id && $data['role'] !== $user->role) {
            return back()->withInput()->withErrors(['role' => 'Kamu tidak bisa mengubah role akunmu sendiri.']);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('ok', "Data pengguna \"{$user->name}\" berhasil diperbarui.");
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate(['role' => ['required', Rule::in(array_keys(User::ROLES))]]);

        if ($user->id === $request->user()->id) {
            return back()->withErrors(['role' => 'Kamu tidak bisa mengubah role akunmu sendiri.']);
        }

        $user->update($data);

        return back()->with('ok', "Role {$user->name} diubah menjadi {$user->roleLabel()}.");
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Kamu tidak bisa menghapus akunmu sendiri yang sedang aktif.']);
        }

        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.users')->with('ok', "Pengguna \"{$nama}\" berhasil dihapus.");
    }
}
