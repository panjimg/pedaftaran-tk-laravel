<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    public const TYPES = ['birth_certificate', 'family_card', 'photo'];

    protected $fillable = ['registration_id', 'file_type', 'file_path', 'status'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }
}
