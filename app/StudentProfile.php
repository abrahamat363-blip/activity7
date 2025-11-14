<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\User;
use App\Group;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'group_id'
    ];

    // Relación con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con Group
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
