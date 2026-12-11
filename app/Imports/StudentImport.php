<?php

namespace App\Imports;

use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class StudentImport implements ToCollection, WithHeadingRow
{
    protected int $classId;

    public function __construct(int $classId)
    {
        $this->classId = $classId;
    }

    public function collection(Collection $collection): void
    {
        $students = [];
        $errors = [];
        $usedNis = [];

        foreach ($collection as $index => $row) {
            $row = $row->toArray();
            $rowNumber = $index + 2;

            // Lewati baris yang benar-benar kosong.
            if (count(array_filter($row, fn ($value) => $value !== null && $value !== '')) === 0) {
                continue;
            }

            $nis = trim((string) ($row['nis'] ?? ''));
            $name = trim((string) ($row['nama'] ?? ''));
            $gender = strtoupper(trim((string) ($row['jenis_kelamin'] ?? '')));
            $birthDate = $row['tanggal_lahir'] ?? null;
            $address = trim((string) ($row['alamat'] ?? ''));

            // Mengubah tanggal Excel menjadi format YYYY-MM-DD.
            if ($birthDate !== null && $birthDate !== '') {
                try {
                    if (is_numeric($birthDate)) {
                        $birthDate = ExcelDate::excelToDateTimeObject(
                            (float) $birthDate
                        )->format('Y-m-d');
                    } else {
                        $birthDate = Carbon::parse($birthDate)->format('Y-m-d');
                    }
                } catch (\Throwable $e) {
                    $birthDate = 'tanggal-tidak-valid';
                }
            } else {
                $birthDate = null;
            }

            $data = [
                'nis' => $nis,
                'name' => $name,
                'gender' => $gender,
                'birth_date' => $birthDate,
                'address' => $address !== '' ? $address : null,
            ];

            $validator = Validator::make($data, [
                'nis' => ['required', 'string', 'max:50'],
                'name' => ['required', 'string', 'max:255'],
                'gender' => ['required', 'in:L,P'],
                'birth_date' => ['nullable', 'date_format:Y-m-d'],
                'address' => ['nullable', 'string', 'max:1000'],
            ], [
                'nis.required' => 'NIS wajib diisi.',
                'name.required' => 'Nama siswa wajib diisi.',
                'gender.in' => 'Jenis kelamin harus diisi L atau P.',
                'birth_date.date_format' => 'Tanggal lahir harus valid.',
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $errors[] = "Baris {$rowNumber}: {$message}";
                }

                continue;
            }

            // Cegah NIS yang sama muncul lebih dari sekali dalam file.
            if (isset($usedNis[$nis])) {
                $errors[] = "Baris {$rowNumber}: NIS {$nis} muncul lebih dari sekali dalam file.";
                continue;
            }

            $usedNis[$nis] = true;

            // Cegah NIS yang sudah terdaftar di database.
            if (Student::where('nis', $nis)->exists()) {
                $errors[] = "Baris {$rowNumber}: NIS {$nis} sudah terdaftar.";
                continue;
            }

            $students[] = [
                'nis' => $nis,
                'name' => $name,
                'gender' => $gender,
                'birth_date' => $birthDate,
                'address' => $address !== '' ? $address : null,
                'class_id' => $this->classId,
                'status' => 'aktif',
            ];
        }

        // Jika ada kesalahan, batalkan seluruh proses import.
        if (!empty($errors)) {
            throw ValidationException::withMessages([
                'file' => $errors,
            ]);
        }

        if (empty($students)) {
            throw ValidationException::withMessages([
                'file' => ['Tidak ada data siswa yang dapat diimpor.'],
            ]);
        }

        // Simpan seluruh data dalam satu transaksi.
        DB::transaction(function () use ($students) {
            foreach ($students as $student) {
                Student::create($student);
            }
        });
    }
}
