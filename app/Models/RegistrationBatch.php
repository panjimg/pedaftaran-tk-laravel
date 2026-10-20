<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegistrationBatch extends Model
{
    protected $fillable = [
        'academic_year_id', 'batch_name', 'quota_tka', 'quota_tkb',
        'form_fee', 're_registration_fee', 'entrance_fee', 'uniform_fee', 'book_fee',
        'first_month_spp_fee', 'start_date', 'end_date', 'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'batch_id');
    }

    public function scopeOpen($query)
    {
        return $query->where('is_active', true)
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->whereHas('academicYear', fn ($year) => $year->where('is_active', true));
    }
}
