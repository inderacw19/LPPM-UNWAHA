<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'dosens';

    protected $fillable = [
        'nidn',
        'nama',
        'fakultas',
        'prodi',
    ];

    /**
     * Relasi ke submission member
     */
    public function submissionMembers()
    {
        return $this->hasMany(SubmissionMember::class);
    }
}