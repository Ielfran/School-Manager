<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
class Teacher extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'employee_number',
        'department',
        'phone',
    ];
    public function user()
    
    {
        // Relationships
        return $this->belongsTo(User::class);
    }
    public function classrooms()
    {
        return $this->hasMany(Classroom::class);
    }
}