<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumniConnect extends Model
{
    /** @use HasFactory<\Database\Factories\AlumniConnectFactory> */
    use HasFactory;

    protected $fillable = [
        'requester_id',
        'recipient_id',
        'connect_status',
    ];

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }
}
