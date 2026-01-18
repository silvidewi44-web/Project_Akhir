<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Tambahkan baris ini untuk mengatasi MassAssignmentException
    protected $fillable = [
        'name',
    ];
}
