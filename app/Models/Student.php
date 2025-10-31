<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name','email','mobile','course_id','registration_date','status','remark','remark_at'
    ];

    protected $casts = [
        'registration_date' => 'date',
        'remark_at' => 'datetime'
    ];

    protected $dates = ['registration_date','remark_at'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function addresses()
    {
        return $this->hasMany(StudentAddress::class);
    }

    public function getVillagesListAttribute()
    {
        return $this->addresses->pluck('village')->filter()->implode(', ');
    }

    public function getAddressesListAttribute()
    {
        return $this->addresses->pluck('address')->filter()->implode(', ');
    }
}
