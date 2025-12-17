<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Freelancer;
use App\Models\Joblist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{


    public function create()
    {
        $joblists = Joblist::where('status','Open')->where('available_bids','>',0)->pluck('job_title','id');
        $freelancers = Freelancer::all();
        return view('bid.create',compact('joblists','freelancers'));
    }

    public function store(Request $request)
    {
        $validData = $request->validate([
            'joblist_id' => 'required',
            'bid_amount' => 'required|numeric|min:0',
            'proposal' => 'required|max:300',
            'estimated_hours' => 'nullable',
            'freelancer_id' => 'required'
        ]);
        DB::transaction(function() use($validData){
            $bid = Bid::create($validData);
            $joblist = Joblist::find($bid->joblist_id);
            $joblist->decrement('available_bids',1);
        });
        return redirect()->route('freelancerIndex')->with('success', 'Success! Bid Submitted');
    }


}
