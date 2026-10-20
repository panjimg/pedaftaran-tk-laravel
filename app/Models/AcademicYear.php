<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    protected $fillable = ['year_name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function batches(): HasMany
    {
        return $this->hasMany(RegistrationBatch::class);
    }
}
