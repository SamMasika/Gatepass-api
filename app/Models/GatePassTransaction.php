<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class GatePassTransaction extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | CHECK-IN STATUSES
    |--------------------------------------------------------------------------
    */
    public const CHECKIN_PENDING = 'PENDING';
    public const CHECKIN_APPROVED = 'APPROVED';
    public const CHECKIN_CHECKED_IN = 'CHECKED_IN';
    public const CHECKIN_REJECTED = 'REJECTED';

    /*
    |--------------------------------------------------------------------------
    | CHECK-OUT STATUSES
    |--------------------------------------------------------------------------
    */
    public const CHECKOUT_PENDING = 'PENDING';
    public const CHECKOUT_EXITING = 'EXITING';
    public const CHECKOUT_CHECKED_OUT = 'CHECKED_OUT';
    public const CHECKOUT_REJECTED = 'REJECTED';

    /*
    |--------------------------------------------------------------------------
    | GATES
    |--------------------------------------------------------------------------
    */
    public const GATE_1 = 'GATE_1';
    public const GATE_2 = 'GATE_2';
    public const INSIDE = 'INSIDE';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'gate_pass_id',
        'visitor_id',
        'transaction_date',

        'approved_by',
        'approved_at',

        'checkin_status',
        'checkin_by',
        'checkin_at',

        'checkout_status',
        'checkout_by',
        'checkout_at',

        'current_gate',
    ];

    /*
    |--------------------------------------------------------------------------
    | ATTRIBUTE CASTING
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'transaction_date' => 'date',

        'approved_at' => 'datetime',
        'checkin_at' => 'datetime',
        'checkout_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function gatePass()
    {
        return $this->belongsTo(GatePass::class);
    }

    public function visitor()
    {
        return $this->belongsTo(GatePassVisitor::class, 'visitor_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function checkinUser()
    {
        return $this->belongsTo(User::class, 'checkin_by');
    }

    public function checkoutUser()
    {
        return $this->belongsTo(User::class, 'checkout_by');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */



    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getIsApprovedAttribute(): bool
    {
        return $this->checkin_status === self::CHECKIN_APPROVED;
    }

    public function getIsCheckedInAttribute(): bool
    {
        return $this->checkin_status === self::CHECKIN_CHECKED_IN;
    }

    public function getIsCheckedOutAttribute(): bool
    {
        return $this->checkout_status === self::CHECKOUT_CHECKED_OUT;
    }

    public function getIsInsideAttribute(): bool
    {
        return $this->current_gate === self::INSIDE;
    }
}
