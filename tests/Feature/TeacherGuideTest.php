<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_sees_guide_links_and_can_view_teacher_guide(): void
    {
        $teacher = User::factory()->create([
            'role'      => 'guru',
            'username'  => 'guru_guide',
            'is_active' => true,
        ]);

        $dash = $this->actingAs($teacher)->get(route('dashboard'));
        $dash->assertStatus(200);
        $dash->assertSee(route('teacher.guide'));
        $dash->assertSee('Petunjuk');

        $guide = $this->actingAs($teacher)->get(route('teacher.guide'));
        $guide->assertStatus(200);
        $guide->assertSee('Petunjuk Penggunaan Aplikasi (Akun Guru)');
        $guide->assertSee('1. Akun Guru, Aktivasi &amp; Keamanan Sandi', false);
        $guide->assertSee('2. Membuat &amp; Mengatur Ujian', false);
        $guide->assertSee('3. Mengelola &amp; Mengimpor Soal', false);
        $guide->assertSee('4. Pemantauan Peserta, Cetak Kartu &amp; Reset Password', false);
        $guide->assertSee('5. Penilaian Otomatis, Rilis Nilai &amp; Rekap Excel', false);
        $guide->assertSee('6. Penanganan Kendala yang Sering Terjadi', false);
    }

    public function test_admin_can_view_teacher_guide(): void
    {
        $admin = User::factory()->create([
            'role'     => 'admin',
            'username' => 'admin_guide',
        ]);

        $this->actingAs($admin)->get(route('teacher.guide'))->assertStatus(200);
    }

    public function test_student_kepsek_and_guest_cannot_access_teacher_guide(): void
    {
        $student = User::factory()->create(['role' => 'siswa', 'username' => 'siswa_guide']);
        $kepsek  = User::factory()->create(['role' => 'kepala_sekolah', 'username' => 'kepsek_guide']);

        $this->get(route('teacher.guide'))->assertRedirect(route('login'));

        $this->actingAs($student)->get(route('teacher.guide'))->assertStatus(403);
        $this->actingAs($kepsek)->get(route('teacher.guide'))->assertStatus(403);

        // Pastikan navbar kepala sekolah tidak menampilkan link petunjuk guru
        $this->actingAs($kepsek)->get(route('dashboard'))->assertDontSee(route('teacher.guide'));
    }
}
