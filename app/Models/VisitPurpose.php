<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose query()
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose withoutTrashed()
 * @mixin \Eloquent
 */
class VisitPurpose extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];
}
