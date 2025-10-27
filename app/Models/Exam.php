<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\classes;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'exam_date', 'class_id'];

     protected $casts = [
        'exam_date' => 'datetime',
    ];
    // Relationship to Class
    public function classroom()
    {
        return $this->belongsTo(classes::class, 'class_id');
    }
}

