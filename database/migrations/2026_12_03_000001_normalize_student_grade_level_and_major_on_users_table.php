<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        User::where('role', 'siswa')
            ->whereNotNull('class_name')
            ->select(['id', 'class_name', 'grade_level', 'major'])
            ->chunkById(200, function ($students) {
                foreach ($students as $student) {
                    $parsed = User::parseClassInfo($student->class_name);
                    $updates = [];

                    $currentGrade = trim((string) $student->grade_level);
                    $rawClass = trim((string) $student->class_name);

                    if ($parsed['grade_level'] !== null && ($currentGrade === '' || strcasecmp($currentGrade, $rawClass) === 0)) {
                        if ($currentGrade !== $parsed['grade_level']) {
                            $updates['grade_level'] = $parsed['grade_level'];
                        }
                    }

                    $currentMajor = trim((string) $student->major);
                    if ($parsed['major'] !== null && $currentMajor === '') {
                        $updates['major'] = $parsed['major'];
                    }

                    if (!empty($updates)) {
                        User::where('id', $student->id)->update($updates);
                    }
                }
            });
    }

    public function down(): void
    {
        // Tidak ada rollback untuk normalisasi nilai turunan dari class_name
    }
};
