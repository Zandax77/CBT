<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'role', 'is_active',
        'student_number', 'class_name', 'grade_level', 'major',
        'plain_password'
    ];
    
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    public function exams() { return $this->hasMany(Exam::class, 'created_by'); }
    public function attempts() { return $this->hasMany(Attempt::class); }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isGuru(): bool { return $this->role === 'guru'; }
    public function isSiswa(): bool { return $this->role === 'siswa'; }
    public function isKepalaSekolah(): bool { return $this->role === 'kepala_sekolah'; }
    public function isActiveAccount(): bool { return (bool) ($this->is_active ?? true); }

    /**
     * Ekstrak tingkat (grade_level) dan jurusan (major) dari nama kelas.
     * Mendukung format berspasi ("XI RPL 1", "XI AK1"), bertanda hubung ("XI-AK-1"),
     * maupun format rapat tanpa spasi ("XIAK1", "XRPL2", "XKKBT1", "11RPL1", "XIPA1").
     *
     * @return array{grade_level: ?string, major: ?string}
     */
    public static function parseClassInfo(?string $className): array {
        $raw = trim((string) $className);
        if ($raw === '') {
            return ['grade_level' => null, 'major' => null];
        }

        // Hilangkan prefiks opsional seperti "Kelas " atau "Kls "
        $cleaned = preg_replace('/^(?:kelas|kls)\s+/i', '', $raw);
        $tokens = preg_split('/[\s\-_\/\.]+/', trim((string) $cleaned), -1, PREG_SPLIT_NO_EMPTY);
        if (empty($tokens)) {
            return ['grade_level' => null, 'major' => null];
        }

        $first = strtoupper($tokens[0]);
        $gradeLevel = null;
        $major = null;

        // 1. Cek prefiks tingkat Romawi + jurusan SMA umum (disambiguasi XIPA1 vs XIIPA1)
        if (preg_match('/^(XIII|XII|XI|X)(IPA|IPS|IBB|MIPA)(?:\d+[A-Z]*)?$/', $first, $m)) {
            $gradeLevel = $m[1];
            $major = $m[2];
        } elseif (preg_match('/^(XIII|XII|XI|X|VIII|VII|IX)([A-Z]*?)(?:\d+[A-Z]*)?$/', $first, $m)) {
            $gradeLevel = $m[1];
            $major = $m[2] !== '' ? $m[2] : null;
        } elseif (preg_match('/^(13|12|11|10|9|8|7|6|5|4|3|2|1)([A-Z]*?)(?:\d+[A-Z]*)?$/', $first, $m)) {
            $gradeLevel = $m[1];
            $major = $m[2] !== '' ? $m[2] : null;
        }

        // 2. Jika jurusan belum ditemukan di token pertama, cek token kedua (misal "XI AK 1" atau "XI AK1")
        if ($gradeLevel !== null && $major === null && isset($tokens[1])) {
            $second = strtoupper(preg_replace('/\d+[A-Z]*$/', '', $tokens[1]));
            if ($second !== '') {
                $major = $second;
            }
        }

        return [
            'grade_level' => $gradeLevel,
            'major'       => $major,
        ];
    }

    /**
     * Dapatkan tingkat kelas (misal: "X", "XI", "XII", atau "10", "11", "12").
     * Jika kolom grade_level kosong atau masih berupa nama kelas utuh (misal "XIAK1"),
     * fallback otomatis mengekstrak dari class_name.
     */
    public function getResolvedGradeLevel(): ?string {
        $grade = trim((string) $this->grade_level);
        if ($grade !== '') {
            $parsed = self::parseClassInfo($grade);
            return $parsed['grade_level'] ?? $grade;
        }
        if (!empty($this->class_name)) {
            return self::parseClassInfo($this->class_name)['grade_level'];
        }
        return null;
    }

    /**
     * Dapatkan jurusan siswa (misal: "RPL", "TKJ", "AK", "IPA", "IPS").
     * Jika kolom major kosong, fallback otomatis mengekstrak dari class_name.
     */
    public function getResolvedMajor(): ?string {
        $major = trim((string) $this->major);
        if ($major !== '') {
            return $major;
        }
        if (!empty($this->class_name)) {
            return self::parseClassInfo($this->class_name)['major'];
        }
        return null;
    }
}
