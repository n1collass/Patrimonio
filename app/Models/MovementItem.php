<?php

namespace App\Models;

use Database\Factories\MovementItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovementItem extends Model
{

    /**
     * @var string
     */
    protected $table = 'movement_items';
}
