<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubmissionMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'member_type',   // dosen | mahasiswa
        'dosen_id',      // nullable
        'name',
        'faculty',
        'study_program',
        'role',          // ketua | anggota | pencipta | penulis
        'order_no',
    ];

    /**
     * Parent submission
     */
    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * Relasi ke dosen (jika member_type = dosen)
     */
    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    /**
     * Helper: apakah dosen
     */
    public function isDosen()
    {
        return $this->member_type === 'dosen';
    }

    /**
     * Helper: apakah mahasiswa
     */
    public function isMahasiswa()
    {
        return $this->member_type === 'mahasiswa';
    }
}