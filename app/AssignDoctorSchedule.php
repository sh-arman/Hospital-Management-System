<?php

namespace App;
use App\Doctor;
use Illuminate\Database\Eloquent\Model;

class AssignDoctorSchedule extends Model
{
    public function doctor()
    {
        return $this->hasOne(Doctor::class,'id', 'doctor_id');
    }
}
