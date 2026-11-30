<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('class_name', 'like', "%{$search}%")
                        ->orWhere('grade', 'like', "%{$search}%")
                        ->orWhere('academic_year', 'like', "%{$search}%");
                });
            })
            ->orderBy('class_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_name' => 'required|string|max:50|unique:classes,class_name',
            'grade' => 'required|string|max:20',
            'academic_year' => 'required|string|max:20',
        ]);

        SchoolClass::create($validated);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function show($id)
    {
        $schoolClass = SchoolClass::with('students', 'schedules')
            ->findOrFail($id);

        return view('admin.classes.show', compact('schoolClass'));
    }

    public function edit($id)
    {
        $schoolClass = SchoolClass::findOrFail($id);

        return view('admin.classes.edit', compact('schoolClass'));
    }

    public function update(Request $request, $id)
    {
        $schoolClass = SchoolClass::findOrFail($id);

        $validated = $request->validate([
            'class_name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('classes', 'class_name')
                    ->ignore($schoolClass->id),
            ],
            'grade' => 'required|string|max:20',
            'academic_year' => 'required|string|max:20',
        ]);

        $schoolClass->update($validated);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $schoolClass = SchoolClass::findOrFail($id);

        if (
            $schoolClass->students()->exists() ||
            $schoolClass->schedules()->exists()
        ) {
            return redirect()
                ->route('admin.classes.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki data murid atau jadwal.');
        }

        $schoolClass->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}