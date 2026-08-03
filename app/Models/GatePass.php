<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GatePass extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */
    protected $fillable = [

        'pass_number',
        'company_id',
        'staff_id',
        'visit_purpose_id',
        'type',
        'is_multi_day',
        'valid_from',
        'valid_to',
        'time_in',
        'time_out',
        'current_gate',
        'contact_person',
        'contact_mobile',
        'remarks',
        'flow',
        'workflow_status',
        'operation_status',
        'created_by',
        'submitted_by',
        'approved_by',
        'expiry_at',
        'submitted_at',
        'approved_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS (VERY IMPORTANT FOR STATUS LOGIC)
    |--------------------------------------------------------------------------
    */
    protected $casts = [

        'valid_from' => 'date',
        'valid_to'   => 'date',

        'time_in' => 'string',
        'time_out' => 'string',
        'submitted_at' => 'datetime',
        'approved_at'  => 'datetime',
        'is_multi_day' => 'boolean',
    ];

    /* =========================================================
     | PASS NUMBER GENERATOR
    ========================================================= */
    public static function generatePassNumber()
    {
        $today = now()->format('ymd');

        $lastPass = self::query()
            ->whereDate('created_at', today())
            ->latest('id')
            ->first();

        $number = 1;

        if ($lastPass) {

            $lastNumber = (int) substr($lastPass->pass_number, -4);

            $number = $lastNumber + 1;
        }

        return 'NIDC/'.'GP/' .
            $today .
            '/' .
            str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /* =========================================================
     | RELATIONSHIPS
    ========================================================= */

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function visitors()
    {
        return $this->hasMany(GatePassVisitor::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function visitPurpose()
    {
        return $this->belongsTo(VisitPurpose::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function logs()
    {
        return $this->hasMany(GatePassLog::class);
    }
    public function transactions()
    {
        return $this->hasMany(GatePassTransaction::class);
    }
    public function todayTransactions()
    {
        return $this->hasMany(GatePassTransaction::class)
            ->whereDate('transaction_date', now()->toDateString());
    }

    public function accessAreas()
    {
        return $this->belongsToMany(
            AccessArea::class,
            'gate_pass_access_areas',
            'gate_pass_id',
            'access_area_id'
        );
    }

    /* =========================================================
     | ACCESSOR
    ========================================================= */

    public function getFullNameAttribute()
    {
        return trim(
            $this->first_name . ' ' .
                $this->middle_name . ' ' .
                $this->last_name
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES (FOR CLEAN QUERIES)
    |--------------------------------------------------------------------------
    */

    public function scopePending($query)
    {
        return $query->where('workflow_status', 'PENDING_SUBMISSION');
    }

    public function scopeInReview($query)
    {
        return $query->where('workflow_status', 'IN_REVIEW');
    }

    public function scopeApproved($query)
    {
        return $query->where('workflow_status', 'APPROVED');
    }

    public function scopeActive($query)
    {
        return $query->where('operation_status', 'ACTIVE');
    }

    public function scopeExpired($query)
    {
        return $query->where('operation_status', 'EXPIRED');
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS HELPERS (VERY IMPORTANT FOR YOUR LOGIC)
    |--------------------------------------------------------------------------
    */

    public function isApproved(): bool
    {
        return $this->workflow_status === 'APPROVED';
    }

    public function isActive(): bool
    {
        return $this->operation_status === 'ACTIVE';
    }

    public function isExpired(): bool
    {
        return $this->operation_status === 'EXPIRED';
    }

    /*
    |--------------------------------------------------------------------------
    | BUSINESS LOGIC HELPERS
    |--------------------------------------------------------------------------
    */

    // Check if pass is still valid based on time window
    public function isWithinValidity(): bool
    {
        return now()->between(
            $this->valid_from->startOfDay(),
            $this->valid_to->endOfDay()
        );
    }

    // Check if any visitor is inside
    public function hasActiveVisitors(): bool
    {
        return $this->visitors()
            ->where('movement_status', 'INSIDE')
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO STATUS CALCULATION (VERY USEFUL)
    |--------------------------------------------------------------------------
    */

    public function updateOperationStatus(): void
    {
        if (!$this->isWithinValidity()) {
            $this->operation_status = 'EXPIRED';
        } elseif ($this->hasActiveVisitors()) {
            $this->operation_status = 'ACTIVE';
        } elseif (
            $this->visitors()
            ->where('movement_status', 'EXITED')
            ->count() > 0
        ) {
            $this->operation_status = 'COMPLETED';
        } else {
            $this->operation_status = 'PENDING';
        }

        $this->save();
    }



}
