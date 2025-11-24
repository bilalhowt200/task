<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Define the table associated with the model (optional, Laravel assumes the plural form)
    protected $table = 'tasks'; 

    // Define the fillable fields (columns you can assign values to)
    protected $fillable = ['title', 'user_id','estimate_hours','description'];
}
