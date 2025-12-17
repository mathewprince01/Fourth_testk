<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectAssignment extends Model
{
    protected $guarded = [];
    public function joblist(){
        return $this->belongsTo(Joblist::class);
    }
    public function freelancer(){
        return $this->belongsTo(Freelancer::class);
    }
}
