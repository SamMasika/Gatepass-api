<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Relationships
     */
    public function staff()
    {
        return $this->hasMany(Staff::class);
    }
}
