<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
protected $fillable = [
    'name',
    'profession',
    'description',
    'professional_vision',
    'mission',
    'location',
    'birth_date',
    'photo',
];
}
