<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    // Menampilkan daftar mata pelajaran
    public function index(Request $request)
    {
        $subjects = Subject::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('subjects.index', compact('subjects'));
    }

    // Menampilkan form tambah mata pelajaran
    public function create()
    {
        return view('subjects.create');
    }

    // Menyimpan mata pelajaran baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:subjects,code',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        Subject::create($validated);

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    // Menampilkan detail mata pelajaran
    public function show($id)
    {
        $subject = Subject::with('schedules.schoolClass', 'schedules.teacher')
            ->findOrFail($id);

        return view('subjects.show', compact('subject'));
    }

    // Menampilkan form edit mata pelajaran
    public function edit($id)
    {
        $subject = Subject::findOrFail($id);

        return view('subjects.edit', compact('subject'));
    }

    // Memperbarui mata pelajaran
    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('subjects', 'code')->ignore($subject->id),
            ],
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $subject->update($validated);

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    // Menghapus mata pelajaran
    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);

        if ($subject->schedules()->exists()) {
            return redirect()
                ->route('admin.subjects.index')
                ->with('error', 'Mata pelajaran tidak dapat dihapus karena masih digunakan dalam jadwal.');
        }

        $subject->delete();

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
