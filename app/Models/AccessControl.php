<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

   class AccessControl extends Model
{
    protected $fillable = ['type', 'value', 'is_allowed'];
}
