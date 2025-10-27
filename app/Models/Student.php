<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'user_id',
        'student_number',
        'gender',
        'date_of_birth',
        'address',
        'phone_number',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function fees(){
        return $this->hasMany(Fee::class);
    }
}