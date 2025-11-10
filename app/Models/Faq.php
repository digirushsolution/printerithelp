<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['brand_name', 'service_id', 'question', 'answer', 'status'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}

