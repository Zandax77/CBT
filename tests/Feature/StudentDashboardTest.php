<?php

namespace Tests\Feature;

use App\Models\Attempt;
use App\Models\Exam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_dashboard_shows_only_active_exams_matching_student_class(): void
    {
        $teacher = User::factory()->create([
            'role'     => 'guru',
            'username' => 'guru_dash',
        ]);

        $student = User::factory()->create([
            'role'           => 'siswa',
            'name'           => 'Siti Aisyah',
            'username'       => 'siti_xrpl1',
            'student_number' => '2026011',
            'class_name'     => 'X RPL 1',
            'grade_level'    => 'X',
            'major'          => 'RPL',
        ]);

        // 1. Aktif & sesuai kelas -> HARUS MUNCUL
        $activeOwnClass = Exam::create([
            'title'            => 'Ujian Web Kelas Sendiri',
            'subject'          => 'Pemrograman Web',
            'target_type'      => 'kelas',
            'class_name'       => 'X RPL 1',
            'starts_at'        => now()->subMinutes(15),
            'ends_at'          => now()->addMinutes(45),
            'duration_minutes' => 60,
            'token'            => 'OWN001',
            'is_published'     => true,
            'created_by'       => $teacher->id,
        ]);

        // 2. Aktif & target umum -> HARUS MUNCUL
        Exam::create([
            'title'            => 'Ujian Literasi Umum Aktif',
            'subject'          => 'Bahasa Indonesia',
            'target_type'      => 'umum',
            'starts_at'        => now()->subMinutes(10),
            'ends_at'          => now()->addMinutes(50),
            'duration_minutes' => 60,
            'token'            => 'GEN001',
            'is_published'     => true,
            'created_by'       => $teacher->id,
        ]);

        // 3. Aktif tapi beda kelas -> TIDAK BOLEH MUNCUL
        Exam::create([
            'title'            => 'Ujian Jaringan Kelas Lain',
            'subject'          => 'Jaringan',
            'target_type'      => 'kelas',
            'class_name'       => 'XI TKJ 2',
            'starts_at'        => now()->subMinutes(15),
            'ends_at'          => now()->addMinutes(45),
            'duration_minutes' => 60,
            'token'            => 'OTH001',
            'is_published'     => true,
            'created_by'       => $teacher->id,
        ]);

        // 4. Draft (is_published = false) meski kelas cocok & rentang waktu masuk -> TIDAK BOLEH MUNCUL
        Exam::create([
            'title'            => 'Ujian Draft Kelas Sendiri',
            'subject'          => 'Basis Data',
            'target_type'      => 'kelas',
            'class_name'       => 'X RPL 1',
            'starts_at'        => now()->subMinutes(15),
            'ends_at'          => now()->addMinutes(45),
            'duration_minutes' => 60,
            'token'            => 'DRF001',
            'is_published'     => false,
            'created_by'       => $teacher->id,
        ]);

        // 5. Belum mulai (scheduled) -> TIDAK BOLEH MUNCUL
        Exam::create([
            'title'            => 'Ujian Terjadwal Mendatang',
            'subject'          => 'Matematika',
            'target_type'      => 'kelas',
            'class_name'       => 'X RPL 1',
            'starts_at'        => now()->addHour(),
            'ends_at'          => now()->addHours(2),
            'duration_minutes' => 60,
            'token'            => 'SCH001',
            'is_published'     => true,
            'created_by'       => $teacher->id,
        ]);

        // 6. Sudah berakhir (expired) -> TIDAK BOLEH MUNCUL
        Exam::create([
            'title'            => 'Ujian Sudah Selesai Waktu',
            'subject'          => 'Fisika',
            'target_type'      => 'kelas',
            'class_name'       => 'X RPL 1',
            'starts_at'        => now()->subHours(2),
            'ends_at'          => now()->subMinute(),
            'duration_minutes' => 60,
            'token'            => 'EXP001',
            'is_published'     => true,
            'created_by'       => $teacher->id,
        ]);

        // Attempt belum selesai tidak dihitung sebagai "Ujian Selesai"
        Attempt::create([
            'exam_id'        => $activeOwnClass->id,
            'user_id'        => $student->id,
            'started_at'     => now()->subMinutes(5),
            'submitted_at'   => null,
            'token_verified' => true,
        ]);

        $res = $this->actingAs($student)->get(route('dashboard'));

        $res->assertStatus(200);
        $res->assertViewHas('exams', fn ($exams) => $exams->count() === 2);
        $res->assertViewHas('attemptCount', 0);

        $res->assertSee('X RPL 1');
        $res->assertSee('NIS: 2026011');
        $res->assertSee('Ujian Web Kelas Sendiri');
        $res->assertSee('Ujian Literasi Umum Aktif');

        $res->assertDontSee('Ujian Jaringan Kelas Lain');
        $res->assertDontSee('Ujian Draft Kelas Sendiri');
        $res->assertDontSee('Ujian Terjadwal Mendatang');
        $res->assertDontSee('Ujian Sudah Selesai Waktu');
    }
}
