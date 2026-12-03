<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class ExamTargetMatchingTest extends TestCase
{
    use RefreshDatabase;

    public function test_parse_class_info_handles_compact_and_spaced_formats(): void
    {
        $cases = [
            'XIAK1'    => ['grade_level' => 'XI', 'major' => 'AK'],
            'XAK2'     => ['grade_level' => 'X', 'major' => 'AK'],
            'XIKKBT1'  => ['grade_level' => 'XI', 'major' => 'KKBT'],
            'XRPL3'    => ['grade_level' => 'X', 'major' => 'RPL'],
            'XIIRPL2'  => ['grade_level' => 'XII', 'major' => 'RPL'],
            '11AK1'    => ['grade_level' => '11', 'major' => 'AK'],
            'XIPA1'    => ['grade_level' => 'X', 'major' => 'IPA'],
            'XIIPA1'   => ['grade_level' => 'XI', 'major' => 'IPA'],
            'XIIIPA1'  => ['grade_level' => 'XII', 'major' => 'IPA'],
            'XI AK 1'  => ['grade_level' => 'XI', 'major' => 'AK'],
            'XI-AK-1'  => ['grade_level' => 'XI', 'major' => 'AK'],
            'XI AK1'   => ['grade_level' => 'XI', 'major' => 'AK'],
            '10 RPL 2' => ['grade_level' => '10', 'major' => 'RPL'],
            'X 1'      => ['grade_level' => 'X', 'major' => null],
        ];

        foreach ($cases as $input => $expected) {
            $this->assertSame($expected, User::parseClassInfo($input), "Failed for class_name '{$input}'");
        }
    }

    public function test_exam_jurusan_and_tingkat_matches_compact_class_names_and_legacy_rows(): void
    {
        $teacher = User::factory()->create(['role' => 'guru', 'username' => 'guru_ak']);

        // Simulasikan baris lama yang grade_level-nya tersimpan mentah sebagai "XIAK1" dan major null
        $legacyXiAk1 = User::factory()->create([
            'role'        => 'siswa',
            'name'        => 'Siswa AK 1',
            'username'    => 'siswa_ak1',
            'class_name'  => 'XIAK1',
            'grade_level' => 'XIAK1',
            'major'       => null,
        ]);

        // Siswa dengan grade_level & major sudah ternormalisasi
        $cleanXiAk2 = User::factory()->create([
            'role'        => 'siswa',
            'name'        => 'Siswa AK 2',
            'username'    => 'siswa_ak2',
            'class_name'  => 'XIAK2',
            'grade_level' => 'XI',
            'major'       => 'AK',
        ]);

        // Siswa beda tingkat (X AK 1) - tidak boleh cocok untuk XI AK
        $xAk1 = User::factory()->create([
            'role'        => 'siswa',
            'name'        => 'Siswa X AK',
            'username'    => 'siswa_xak',
            'class_name'  => 'XAK1',
            'grade_level' => 'XAK1',
            'major'       => null,
        ]);

        // Siswa beda jurusan (XI RPL 1) - tidak boleh cocok untuk XI AK
        $xiRpl1 = User::factory()->create([
            'role'        => 'siswa',
            'name'        => 'Siswa XI RPL',
            'username'    => 'siswa_xirpl',
            'class_name'  => 'XIRPL1',
            'grade_level' => 'XIRPL1',
            'major'       => null,
        ]);

        $exam = Exam::create([
            'title'            => 'Ujian Akuntansi XI',
            'subject'          => 'Akuntansi Dasar',
            'target_type'      => 'jurusan',
            'target_level'     => 'XI',
            'target_major'     => 'AK',
            'starts_at'        => now()->subMinutes(10),
            'ends_at'          => now()->addMinutes(60),
            'duration_minutes' => 60,
            'token'            => 'AKXI01',
            'is_published'     => true,
            'created_by'       => $teacher->id,
        ]);

        $this->assertTrue($exam->matchesStudent($legacyXiAk1));
        $this->assertTrue($exam->matchesStudent($cleanXiAk2));
        $this->assertFalse($exam->matchesStudent($xAk1));
        $this->assertFalse($exam->matchesStudent($xiRpl1));
        $this->assertSame(2, $exam->countEligibleStudents());

        // Pastikan halaman peserta menampilkan kedua siswa XI AK
        $response = $this->actingAs($teacher)->get(route('exams.participants', $exam));
        $response->assertStatus(200);
        $response->assertSee('Siswa AK 1');
        $response->assertSee('Siswa AK 2');
        $response->assertDontSee('Siswa X AK');
        $response->assertDontSee('Siswa XI RPL');

        // Pastikan siswa XI AK melihat ujian ini di daftar ujian siswa
        $studentResponse = $this->actingAs($legacyXiAk1)->get(route('attempts.index'));
        $studentResponse->assertStatus(200);
        $studentResponse->assertSee('Ujian Akuntansi XI');

        $otherResponse = $this->actingAs($xAk1)->get(route('attempts.index'));
        $otherResponse->assertStatus(200);
        $otherResponse->assertDontSee('Ujian Akuntansi XI');
    }

    public function test_student_store_and_import_extract_grade_and_major_from_compact_class_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'admin_test']);

        $this->actingAs($admin)->post(route('admin.students.store'), [
            'student_number' => '9001',
            'name'           => 'Budi AK',
            'username'       => 'budi_ak',
            'class_name'     => 'XIAK1',
            'password'       => 'password123',
        ])->assertRedirect(route('admin.students.index'));

        $stored = User::where('username', 'budi_ak')->firstOrFail();
        $this->assertSame('XI', $stored->grade_level);
        $this->assertSame('AK', $stored->major);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray([
            ['nomor_induk', 'nama', 'kelas', 'username', 'password'],
            ['9002', 'Siti KKBT', 'XIKKBT2', 'siti_kkbt', 'secret123'],
        ]);

        $tempPath = tempnam(sys_get_temp_dir(), 'import_students_') . '.xlsx';
        (new Xlsx($spreadsheet))->save($tempPath);

        $file = new UploadedFile(
            $tempPath,
            'students.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $this->actingAs($admin)->post(route('admin.students.import'), [
            'file' => $file,
        ])->assertRedirect();

        @unlink($tempPath);

        $imported = User::where('username', 'siti_kkbt')->firstOrFail();
        $this->assertSame('XI', $imported->grade_level);
        $this->assertSame('KKBT', $imported->major);
    }

    public function test_exam_create_form_includes_student_level_and_major_suggestions(): void
    {
        $teacher = User::factory()->create(['role' => 'guru', 'username' => 'guru_suggest']);
        User::factory()->create([
            'role'       => 'siswa',
            'username'   => 'siswa_suggest',
            'class_name' => 'XIAK1',
        ]);

        $response = $this->actingAs($teacher)->get(route('exams.create'));
        $response->assertStatus(200);
        $response->assertSee('target_level_options');
        $response->assertSee('target_major_options');
        $response->assertSee('value="XI"', false);
        $response->assertSee('value="AK"', false);
    }
}
