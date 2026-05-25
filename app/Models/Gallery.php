<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    // category_id সম্পূর্ণ বাদ দেওয়া হলো
    protected $fillable = [
        'title',
        'image'
    ];
}