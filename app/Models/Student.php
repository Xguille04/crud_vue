<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    // Añade esta línea:
    protected $fillable = ['name', 'phone'];
}
