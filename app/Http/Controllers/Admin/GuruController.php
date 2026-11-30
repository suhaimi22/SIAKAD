<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    // Menampilkan daftar akun guru
    public function index()
    {
        $gurus = User::where('role', 'guru')
            ->with('teacher')
            ->latest()
            ->get();

        return view('admin.guru.index', compact('gurus'));
    }

    // Menampilkan form tambah guru
    public function create()
    {
        return view('admin.guru.create');
    }

    // Menyimpan akun dan identitas guru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'nip' => 'required|string|max:30|unique:teachers,nip',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'guru',
            ]);

            Teacher::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
                'name' => $validated['name'],
            ]);
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Akun dan data Guru berhasil ditambahkan.');
    }

    public function edit(User $guru)
    {
        if ($guru->role !== 'guru') {
            abort(403); 
        }

        $guru->load('teacher');

        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, User $guru)
    {
        if ($guru->role !== 'guru') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'nip' => 'required|string|max:30|unique:teachers,nip,' . $guru->teacher->id,
            'email' => 'required|email|max:255|unique:users,email,' . $guru->id,
            'password' => 'nullable|string|min:8',
        ]);

        DB::transaction(function () use ($validated, $guru) {
            $guru->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $guru->teacher->update([
                'name' => $validated['name'],
                'nip' => $validated['nip'],
            ]);

            if (!empty($validated['password'])) {
                $guru->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data Guru berhasil diperbarui.');
    }

    // Menghapus akun guru
    public function destroy(User $guru)
    {
        if ($guru->role !== 'guru') {
            abort(403);
        }

        $guru->delete();

        return redirect()->route('admin.guru.index')
            ->with('success', 'Akun Guru berhasil dihapus.');
    }
}
