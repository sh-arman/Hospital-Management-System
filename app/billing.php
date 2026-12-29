<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class billing extends Model
{
    //
    public function doctor_info(){
        return $this->belongsTo("App\Doctor","doctor_id","id");
    }
}
