<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscribed extends Model
{
    protected $table = "subscribe";
    protected $fillable = [
        'email',
    ];
}
