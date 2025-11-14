<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = ['name'];

    public function students()
    {
        return $this->hasMany(StudentProfile::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_group');
    }
}
