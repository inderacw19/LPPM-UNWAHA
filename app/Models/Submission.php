<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'number',
        'title',
        'year',
        'summary',
        'status',
        'notes',
        'submitter_email',
        'submitted_at',
        'published_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    /**
     * MEMBERS (Ketua + Anggota + dst)
     */
    public function members()
    {
        return $this->hasMany(SubmissionMember::class);
    }

    /**
     * FILES (proposal, rab, surat, dll)
     */
    public function files()
    {
        return $this->hasMany(SubmissionFile::class);
    }

    /**
     * Ketua pengusul (helper)
     */
    public function leader()
    {
        return $this->hasOne(SubmissionMember::class)
            ->where('role', 'ketua');
    }
}
