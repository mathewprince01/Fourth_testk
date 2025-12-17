<?php

namespace App\Http\Controllers;

use App\Events\AcceptEvent;
use App\Events\RejectEvent;
use App\Mail\JobAcceptMail;
use App\Mail\JobRejectMail;
use App\Models\Joblist;
use App\Models\ProjectAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ProjectController extends Controller
{
    public function assignJob(Request $request){
        $validData = $request->validate([
            'joblist_id' => 'required',
            'freelancer_id' => 'required'
        ]);
        $project = ProjectAssignment::create($validData);
        $joblist = Joblist::find($validData['joblist_id']);
        $joblist->update(['status'=>'Assigned']);
        $joblist->save();
        foreach($joblist->bids as $bid){
            $freelancer_name = $bid->freelancer->name;
            $freelancer_email = $bid->freelancer->email;
            if($project->freelancer_id == $bid->freelancer_id){
                $bid->update(['status'=> 'Accepted']);
                event(new AcceptEvent($freelancer_name,$freelancer_email));

            }
            else
            {
                $bid->update(['status'=>'Rejected']);
                event(new RejectEvent($freelancer_name,$freelancer_email));
            }
        }
        return redirect()->route('joblist.index')->with('success', 'Success! Job Assigned to Freelancer');
    }
}
