<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class fee extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'amount', 'due_date', 'paid'
    ];

    // Each fee belongs to a student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
