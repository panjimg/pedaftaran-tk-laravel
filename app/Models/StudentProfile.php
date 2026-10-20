<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    protected $fillable = [
        'registration_id', 'full_name', 'nickname', 'gender', 'birth_place',
        'birth_date', 'child_number', 'religion',
    ];

    protected $casts = ['birth_date' => 'date'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }
}
