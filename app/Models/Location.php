<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    public function country(){
        return $this->belongsTo(Country::class);
    }
    public function joblist(){
        return $this->belongsTo(Joblist::class);
    }
}
