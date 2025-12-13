<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $table = 'teachers';
    protected $primaryKey = 'tid';

    // If your primary key is not auto-increment integer, you’d adjust these,
    // but here we keep default (incrementing int)
    protected $fillable = [
        'full_name',
        'tel',
    ];
}
