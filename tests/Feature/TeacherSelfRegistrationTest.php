<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TeacherSelfRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role'      => 'admin',
            'username'  => 'admin_reg_test',
            'is_active' => true,
        ]);
    }

    public function test_login_page_has_teacher_register_link_and_page_renders(): void
    {
        $loginRes = $this->get(route('login'));
        $loginRes->assertStatus(200);
        $loginRes->assertSee(route('register.teacher'));

        $regRes = $this->get(route('register.teacher'));
        $regRes->assertStatus(200);
        $regRes->assertSee('Pendaftaran Akun Guru');
    }

    public function test_teacher_can_self_register_as_inactive_and_cannot_login_until_activated(): void
    {
        $res = $this->post(route('register.teacher.post'), [
            'name'                  => 'Rina Marlina, S.Pd',
            'username'              => '  Rina_Guru  ',
            'email'                 => 'rina@sekolah.sch.id',
            'password'              => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
        ]);

        $res->assertRedirect(route('login'));
        $res->assertSessionHas('success');

        $teacher = User::where('username', 'rina_guru')->first();
        $this->assertNotNull($teacher);
        $this->assertEquals('guru', $teacher->role);
        $this->assertFalse($teacher->is_active);
        $this->assertNull($teacher->plain_password);
        $this->assertTrue(Hash::check('Rahasia123', $teacher->password));

        // Tidak bisa login sebelum diaktifkan admin
        $loginRes = $this->post(route('login.post'), [
            'username' => 'rina_guru',
            'password' => 'Rahasia123',
        ]);
        $loginRes->assertSessionHasErrors('username');
        $this->assertGuest();

        // Jika sudah terlanjur memiliki sesi, route guru tetap ditolak 403 saat nonaktif
        $this->actingAs($teacher)->get(route('exams.index'))->assertStatus(403);
    }

    public function test_teacher_registration_validates_fields(): void
    {
        User::factory()->create([
            'role'     => 'guru',
            'username' => 'sudah_ada',
            'email'    => 'ada@sekolah.sch.id',
        ]);

        $res = $this->post(route('register.teacher.post'), [
            'name'                  => 'Guru Baru',
            'username'              => 'sudah_ada',
            'email'                 => 'ada@sekolah.sch.id',
            'password'              => '12345',
            'password_confirmation' => 'beda',
        ]);

        $res->assertSessionHasErrors(['username', 'email', 'password']);
    }

    public function test_admin_sees_pending_notice_and_can_activate_teacher(): void
    {
        $admin = $this->createAdmin();

        $pendingTeacher = User::factory()->create([
            'name'      => 'Pak Dedi Kurniawan',
            'username'  => 'dedi_guru',
            'password'  => 'Rahasia123',
            'role'      => 'guru',
            'is_active' => false,
        ]);

        // Dashboard admin menampilkan pemberitahuan pendaftaran guru menunggu aktivasi
        $dashRes = $this->actingAs($admin)->get(route('dashboard'));
        $dashRes->assertStatus(200);
        $dashRes->assertSee('1 Pendaftaran Akun Guru Menunggu Aktivasi');

        // Halaman kelola guru filter pending menampilkan guru tersebut
        $listRes = $this->actingAs($admin)->get(route('admin.teachers.index', ['status' => 'pending']));
        $listRes->assertStatus(200);
        $listRes->assertSee('Pak Dedi Kurniawan');
        $listRes->assertSee('Menunggu Aktivasi');

        // Admin mengaktifkan akun guru
        $activateRes = $this->actingAs($admin)->post(route('admin.teachers.activate', $pendingTeacher));
        $activateRes->assertRedirect();
        $activateRes->assertSessionHas('success');

        $pendingTeacher->refresh();
        $this->assertTrue($pendingTeacher->is_active);

        // Setelah diaktifkan, guru bisa login dan mengakses menu ujian
        auth()->logout();
        $loginRes = $this->post(route('login.post'), [
            'username' => 'dedi_guru',
            'password' => 'Rahasia123',
        ]);
        $loginRes->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($pendingTeacher);

        $this->actingAs($pendingTeacher)->get(route('exams.index'))->assertStatus(200);
    }

    public function test_admin_can_bulk_activate_and_deactivate_teachers(): void
    {
        $admin = $this->createAdmin();

        $t1 = User::factory()->create(['role' => 'guru', 'username' => 'g_pending_1', 'is_active' => false]);
        $t2 = User::factory()->create(['role' => 'guru', 'username' => 'g_pending_2', 'is_active' => false]);
        $student = User::factory()->create(['role' => 'siswa', 'username' => 's_biasa', 'is_active' => true]);

        // Aktivasi massal
        $bulkRes = $this->actingAs($admin)->post(route('admin.teachers.bulk_activate'), [
            'teacher_ids' => [$t1->id, $t2->id],
        ]);
        $bulkRes->assertRedirect();
        $this->assertTrue($t1->fresh()->is_active);
        $this->assertTrue($t2->fresh()->is_active);

        // Nonaktifkan t1
        $deactRes = $this->actingAs($admin)->post(route('admin.teachers.deactivate', $t1));
        $deactRes->assertRedirect();
        $this->assertFalse($t1->fresh()->is_active);

        // Endpoint aktivasi menolak selain role guru (404)
        $this->actingAs($admin)->post(route('admin.teachers.activate', $student))->assertStatus(404);

        // Non-admin tidak boleh mengakses endpoint aktivasi
        $this->actingAs($t2)->post(route('admin.teachers.activate', $t1))->assertStatus(403);
        $this->actingAs($student)->post(route('admin.teachers.bulk_activate'), ['teacher_ids' => [$t1->id]])->assertStatus(403);
    }
}
