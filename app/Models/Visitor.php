<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GatePass> $gatePasses
 * @property-read int|null $gate_passes_count
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor query()
 * @mixin \Eloquent
 */
class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'company_id',
        'email',
        'phone',
        'notes',
    ];

    /**
     * Visitor belongs to a company (optional).
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Gate passes this visitor belongs to (many-to-many).
     */
    public function gatePasses()
    {
        return $this->belongsToMany(GatePass::class, 'gate_pass_visitor');
    }
}
