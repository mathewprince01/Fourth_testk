<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Bid;

class Joblist extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $casts = [
        'skills' => 'array'
    ];
    public function country(){
        return $this->belongsTo(Country::class);
    }
    public function location(){
        return $this->belongsTo(Location::class);
    }
    public function client(){
        return $this->belongsTo(Client::class);
    }
    public function bids(){
        return $this->hasMany(Bid::class,'joblist_id');
    }
    public function project_assignment(){
        return $this->hasOne(ProjectAssignment::class);
    }
}
