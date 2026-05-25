<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'images',
    ];

    // Array কাস্টিং (খুবই জরুরি)
    protected $casts = [
        'images' => 'array',
    ];
}