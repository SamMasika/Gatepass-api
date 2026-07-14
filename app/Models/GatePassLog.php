<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class GatePassLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'gate_pass_id',
        'action',
        'from_status',
        'to_status',
        'gate',
        'performed_by',
        'note'
    ];


    public function gatePass()
    {
        return $this->belongsTo(GatePass::class);
    }

    public function performedBy()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
