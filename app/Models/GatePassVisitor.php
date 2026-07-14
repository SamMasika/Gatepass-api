<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GatePassVisitor extends Model
{
    use HasFactory;

    protected $table = 'gate_pass_visitors';


    protected $fillable = [

        // RELATION
        'gate_pass_id',

        // VISITOR INFO
        'first_name',
        'middle_name',
        'last_name',

        'phone',
        'email',
        'id_number',
        'company_id',

        // APPROVAL
        'approval_status',
        'approved_by',
        'approved_at',
        'rejection_reason',

        // GATE CONTROL
        'current_gate',

        // MOVEMENT
        'movement_status',

        // AUDIT
        'checked_in_at',
        'checked_out_at',

        'checked_in_by',
        'checked_out_by',
    ];



    /*
    |----------------------------------------------------
    | RELATIONSHIP
    |----------------------------------------------------
    */


    /**
     * MASTER GATE PASS
     */
    public function gatePass()
    {
        return $this->belongsTo(GatePass::class);
    }

    /**
     * APPROVED BY
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * CHECKED IN BY
     */
    public function checkedInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    /**
     * CHECKED OUT BY
     */
    public function checkedOutBy()
    {
        return $this->belongsTo(User::class, 'checked_out_by');
    }
    public function transactions()
    {
        return $this->hasMany(GatePassTransaction::class, 'visitor_id');
    }
    public function todayTransactions()    {
        return $this->hasMany(GatePassTransaction::class, 'visitor_id')
            ->whereDate('transaction_date', now()->toDateString());
    }
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /**
     * FULL NAME
     */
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
    | HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * CHECK IF APPROVED
     */
    public function isApproved()
    {
        return $this->approval_status === 'APPROVED';
    }

    /**
     * CHECK IF REJECTED
     */
    public function isRejected()
    {
        return $this->approval_status === 'REJECTED';
    }

    /**
     * CHECK IF INSIDE
     */
    public function isInside()
    {
        return $this->movement_status === 'INSIDE';
    }

    /**
     * CHECK IF EXITED
     */
    public function isExited()
    {
        return $this->movement_status === 'EXITED';
    }

    /**
     * CHECK IF DENIED
     */
    public function isDenied()
    {
        return $this->movement_status === 'DENIED';
    }

    /**
     * CHECK IF AT GATE 1
     */
    public function isAtGate1()
    {
        return $this->current_gate === 'GATE_1';
    }

    /**
     * CHECK IF AT GATE 2
     */
    public function isAtGate2()
    {
        return $this->current_gate === 'GATE_2';
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * APPROVED VISITORS
     */
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'APPROVED');
    }

    /**
     * INSIDE VISITORS
     */
    public function scopeInside($query)
    {
        return $query->where('movement_status', 'INSIDE');
    }

    /**
     * VISITORS AT GATE 1
     */
    public function scopeGate1($query)
    {
        return $query->where('current_gate', 'GATE_1');
    }

    /**
     * VISITORS AT GATE 2
     */
    public function scopeGate2($query)
    {
        return $query->where('current_gate', 'GATE_2');
    }
}
