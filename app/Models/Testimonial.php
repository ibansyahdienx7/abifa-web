<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'email',
        'company',
        'position',
        'rating',
        'message',
        'status',
    ];

    protected $casts = [
        'rating' => 'float',
    ];

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
