<?php

namespace App\Models;

use App\Enums\MovementStatus;
use Database\Factories\MovementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movement extends Model
{


    use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'movements';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'number',
        'total_price',
        'status',
        'currency',
        'shipping_price',
        'shipping_method',
        'notes',
    ];

    protected $casts = [
        'status' => MovementStatus::class,
    ];


    /** @return BelongsTo<Responsible, $this> */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(Responsible::class, 'responsible_id');
    }

    /** @return HasMany<MovementItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(MovementItem::class, 'movement_id');
    }

}
