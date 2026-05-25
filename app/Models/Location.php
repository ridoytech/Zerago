<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
    'city_name', 'branch_name', 'email', 'phone', 'map_link', 'address', 'description'
];
}
