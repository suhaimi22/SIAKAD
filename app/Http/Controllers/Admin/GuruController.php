<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    // 1. TAMPILKAN DATA (Menggabungkan tabel users & teachers)
    public function index(Request $request)
    {
        $search = $request->search;

        $gurus = User::with('teacher')
            ->where('role', 'guru')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhereHas('teacher', function ($q) use ($search) {
                          $q->where('nip', 'like', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate(10);

        return view('admin.guru.index', compact('gurus'));
    }

    // 2. TAMBAH GURU BARU (Simpan ke users + teachers sekaligus)
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nip'      => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request) {
            // Simpan akun login di tabel users
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'guru',
            ]);

            // Langsung simpan profil & NIP di tabel teachers
            Teacher::create([
                'user_id' => $user->id,
                'nip'     => $request->nip,
                'name'    => $request->name,
            ]);
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru dan akun berhasil ditambahkan!');
    }

    // 3. EDIT GURU (Update tabel users + teachers sekaligus)
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nip'   => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request, $user) {
            $user->name  = $request->name;
            $user->email = $request->email;
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();

            // Update atau buat profil di tabel teachers jika belum ada
            Teacher::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip'  => $request->nip,
                    'name' => $request->name,
                ]
            );
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // 4. HAPUS GURU (Hapus dari teachers & users sekaligus)
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        DB::transaction(function () use ($user) {
            Teacher::where('user_id', $user->id)->delete();
            $user->delete();
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus!');
    }

    // 5. EXPORT & IMPORT EXCEL (Sudah sinkron ke kedua tabel)
    public function export()
    {
        $gurus = User::with('teacher')->where('role', 'guru')->get();
        $filename = 'data-guru.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($gurus) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['NIP', 'Nama Lengkap', 'Email'], ',');

            foreach ($gurus as $guru) {
                fputcsv($file, [
                    $guru->teacher->nip ?? '-',
                    $guru->name,
                    $guru->email,
                ], ',');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,txt']);

        $path = $request->file('file')->getRealPath();
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $delimiter = str_contains($lines[0] ?? '', ';') ? ';' : ',';

        $file = fopen($path, 'r');
        fgetcsv($file, 1000, $delimiter);

        while (($row = fgetcsv($file, 1000, $delimiter)) !== false) {
            if (count($row) < 3 || empty(trim($row[2]))) continue;

            $nip   = trim($row[0]);
            $nama  = trim($row[1]);
            $email = trim($row[2]);

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name'     => $nama,
                    'role'     => 'guru',
                    'password' => bcrypt('password123'),
                ]
            );

            Teacher::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip'  => ($nip !== '' && $nip !== '-') ? $nip : null,
                    'name' => $nama,
                ]
            );
        }
        fclose($file);

        return back()->with('success', 'Data guru berhasil diimport!');
    }
}
