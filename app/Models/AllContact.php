<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllContact extends Model
{
    protected $table = "all_contacts";

    protected $fillable = [
        'brand',
        'model',
        'name',
        'email',
        'otp',
        'email_verified_at',
        'phone',
        'issue',
    ];
}