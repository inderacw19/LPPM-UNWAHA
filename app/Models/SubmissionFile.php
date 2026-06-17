<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubmissionFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'file_type',   // proposal, rab, surat, dll
        'file_name',
        'file_path',
    ];
    const UPDATED_AT = null;

    /**
     * Parent submission
     */
    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * Helper URL file (opsional)
     */
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }
}