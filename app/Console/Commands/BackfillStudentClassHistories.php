<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\StudentClassHistory;
use Illuminate\Support\Facades\DB;

class BackfillStudentClassHistories extends Command
{
    protected $signature = 'students:backfill-class-histories';

    protected $description = 'Mengisi riwayat kelas awal untuk siswa yang sudah terdaftar';

    public function handle(): int
    {
        $created = 0;
        $skipped = 0;

        DB::transaction(function () use (&$created, &$skipped) {

            Student::with('schoolClass')
                ->chunkById(100, function ($students) use (&$created, &$skipped) {

                    foreach ($students as $student) {

                        $class = $student->schoolClass;

                        if (!$class) {
                            $skipped++;
                            continue;
                        }

                        $gradeLevel = strtoupper(trim((string) $class->grade));

                        $exists = StudentClassHistory::where(
                            'student_id',
                            $student->id
                        )->where('class_id', $class->id)
                         ->where('academic_year', $class->academic_year)
                         ->exists();

                        if ($exists) {
                            $skipped++;
                            continue;
                        }

                        StudentClassHistory::create([
                            'student_id' => $student->id,
                            'class_id' => $class->id,
                            'grade_level' => $gradeLevel,
                            'academic_year' => $class->academic_year,
                            'status' => match ($student->status) {
                                'berhenti' => 'berhenti',
                                'alumni' => 'selesai',
                                default => 'berlangsung',
                            },
                        ]);

                        $created++;
                    }
                });
        });

        $this->info("Riwayat berhasil dibuat: {$created}");
        $this->info("Data dilewati: {$skipped}");

        return self::SUCCESS;
    }
}