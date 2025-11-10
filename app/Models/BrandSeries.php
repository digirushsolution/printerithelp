<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandSeries extends Model {
    use HasFactory;

    protected $fillable = ['brand_name', 'series_name', 'slug', 'status'];


}

