<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_name', 
        'image', 
        'service_description', 
        'extra_details'
    ];

    // JSON ডাটাকে Array-তে কনভার্ট করার ম্যাজিক
    protected $casts = [
        'extra_details' => 'array',
    ];
}