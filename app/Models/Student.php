<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ import
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory; // ✅ important

    protected $fillable = ['name', 'email', 'age'];
}
