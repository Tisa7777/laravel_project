<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $table = 'tbl_student';
    protected $primaryKey = 'sid';
    protected $fillable = ['name', 'gender', 'major', 'year'];  
}
