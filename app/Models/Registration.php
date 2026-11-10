<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    public const STATUSES = [
        'PENDING_PAYMENT', 'PAID_FORM', 'SUBMITTED', 'VERIFIED',
        'REVISION_REQUIRED', 'ACCEPTED', 'REJECTED', 'OFFICIAL_STUDENT',
    ];

    protected $fillable = [
        'registration_number', 'user_id', 'batch_id', 'target_class', 'status',
        'uniform_size', 'nis', 'admin_notes', 'entry_date', 'entry_announcement',
    ];

    protected $casts = [
        'entry_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(RegistrationBatch::class, 'batch_id');
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function parentProfile(): HasOne
    {
        return $this->hasOne(ParentProfile::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
