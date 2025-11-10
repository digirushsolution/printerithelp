<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_name',
        'brand',
        'slug',
        'icon',
        'banner_image',
        'description',
        'status',
        'meta_title',
        'meta_keyword',
        'schema',
        'meta_description'
    ];



}