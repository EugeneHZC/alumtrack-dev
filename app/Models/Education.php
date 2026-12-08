<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Education extends Model
{
    /** @use HasFactory<\Database\Factories\EducationFactory> */
    use HasFactory;

    protected $table = 'education';

    protected $fillable = [
        'degree',
        'start_month',
        'start_year',
        'end_month',
        'end_year',
        'cgpa',
        'verification_status',
        'programme_id',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'start_month' => 'integer',
            'start_year' => 'integer',
            'end_month' => 'integer',
            'end_year' => 'integer',
        ];
    }

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function institution()
    {
        return $this->programme->faculty->institution;
    }
}

