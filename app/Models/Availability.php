<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'organization_id',
    'user_id',
    'day_of_week',
    'start_time',
    'end_time'
])]
class Availability extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string|null
     */
    protected $table = 'availability';

    /**
     * RELATIONS
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
