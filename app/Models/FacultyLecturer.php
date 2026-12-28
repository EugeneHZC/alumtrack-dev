<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacultyLecturer extends Model
{
    /** @use HasFactory<\Database\Factories\FacultyLecturerFactory> */
    use HasFactory;

    protected $fillable = [
        'faculty_id',
        'lecturer_id',
    ];

    public $timestamps = false;

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }
}
