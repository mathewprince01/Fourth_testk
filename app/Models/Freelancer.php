<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Freelancer extends Model
{
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function bids(){
        return $this->hasMany(Bid::class);
    }
    public function project_assignment(){
        return $this->hasOne(ProjectAssignment::class);
    }

}
