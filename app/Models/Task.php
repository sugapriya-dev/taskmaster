<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Add this line - specify which fields can be mass assigned
    protected $fillable = [
        'title',
        'description',
        'category',
        'is_completed',
        'due_date'
    ];
}