<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $table = 'library'; // Explicitly define table name

    protected $fillable = ['book_title', 'author', 'available'];
}
