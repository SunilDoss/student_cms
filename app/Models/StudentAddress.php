<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAddress extends Model
{
    protected $fillable = ['student_id','village','address'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
