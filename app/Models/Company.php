<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Company extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const COMPANY_STATUSES =  [
        self::STATUS_APPROVED,
        self::STATUS_PENDING,
        self::STATUS_REJECTED
    ];

    protected $fillable = [
        'user_id',
        'company_name',
        'bulstat',
        'mol',
        'is_vat_registered',
        'status',
        'approved_at',
    ];

    protected $casts = [
        'is_vat_registered' => 'boolean',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the user associated with the company.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Determine whether the company is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Determine whether the company is pending approval.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Determine whether the company is rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }
}
