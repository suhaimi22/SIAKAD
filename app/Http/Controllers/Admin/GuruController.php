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
        $filename = 'Data-Guru-SIAKAD.xls';

        $headers = [
            'Content-Type'        => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($gurus) {
            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
            echo '<body>';
            echo '<table border="1" style="border-collapse: collapse; width: 100%;">';
            echo '<thead>
                    <tr style="background-color: #1E325C; color: #ffffff; font-weight: bold;">
                        <th style="padding: 8px;">NIP</th>
                        <th style="padding: 8px;">Nama Lengkap</th>
                        <th style="padding: 8px;">Email</th>
                    </tr>
                </thead>';
            echo '<tbody>';

            foreach ($gurus as $guru) {
                $nip = $guru->teacher->nip ?? ($guru->nip ?? '-');
                echo '<tr>';
                // Tanda petik satu atau mso-number-format:\@ mencegah NIP panjang berubah jadi angka ilmiah (E+17) di Excel
                echo '<td style="padding: 6px; mso-number-format:\@;">' . e($nip) . '</td>';
                echo '<td style="padding: 6px;">' . e($guru->name) . '</td>';
                echo '<td style="padding: 6px;">' . e($guru->email) . '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
            echo '</body></html>';
        };

        return response()->stream($callback, 200, $headers);
    }
}