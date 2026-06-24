<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
#[Table(timestamps: false)]
class Player extends Model
{
    //
    protected $fillable = [
        'name',
        'jersey_no',
        'done',
    ];
}
