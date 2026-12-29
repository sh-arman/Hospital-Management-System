<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'room_no',
        'department_id',
        'description',
        'room_status',
    ];
    public function department()
    {
        return $this->hasOne(Department::class,'id', 'department_id');
    }
}
