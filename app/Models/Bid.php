<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Joblist;

class Bid extends Model
{
    protected $guarded = [];

    public function joblist(){
        return $this->belongsTo(Joblist::class,'joblist_id');
    }
    public function freelancer(){
        return $this->belongsTo(Freelancer::class);
    }
}
