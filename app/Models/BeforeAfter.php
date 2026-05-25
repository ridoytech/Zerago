<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeforeAfter extends Model
{
    use HasFactory;
    
    // category_id বাদ দেওয়া হলো
    protected $fillable = ['title', 'before_image', 'after_image'];
}