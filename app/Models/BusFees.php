<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusFees extends Model
{
    protected $fillable = ['route','amount'];
}
