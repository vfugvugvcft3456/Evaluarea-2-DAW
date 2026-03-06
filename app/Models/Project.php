<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Această linie permite Laravel să salveze datele în aceste coloane
    protected $fillable = [
        'name', 
        'description', 
        'status', 
        'start_date'
    ];
}