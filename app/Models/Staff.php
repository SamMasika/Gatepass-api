<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $section_id
 * @property string $firstname
 * @property string|null $middlename
 * @property string $lastname
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $position
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $full_name
 * @property-read \App\Models\Section $section
 * @method static \Illuminate\Database\Eloquent\Builder|Staff newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Staff newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Staff query()
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereFirstname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereLastname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereMiddlename($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereSectionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $fillable = [
        'section_id',
        'firstname',
        'middlename',
        'lastname',
        'email',
        'phone',
        'position',
    ];

    /**
     * Relationships
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Accessors
     */

    // 🔹 Full name (VERY useful for your frontend)
    public function getFullNameAttribute()
    {
        return trim(
            "{$this->firstname} " .
                ($this->middlename ? $this->middlename . ' ' : '') .
                "{$this->lastname}"
        );
    }
}
