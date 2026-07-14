<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
    ];
    
    public function gatePasses()
    {
        return $this->belongsToMany(GatePass::class);
    }
}
