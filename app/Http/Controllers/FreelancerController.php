<?php

namespace App\Http\Controllers;

use App\Exports\FreelancerEarning;
use App\Models\Freelancer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class FreelancerController extends Controller
{
    public function index(){
        $user = Auth::user();
        $query = Freelancer::with('bids','project_assignment');
        if($user->role == 'Freelancer'){
            $query->where('user_id', $user->id)->first();
        }
        $freelancers = $query->get();
        return view('freelancer.view',compact('freelancers'));
    }
    public function bidHistory($id){
        $freelancer = Freelancer::findOrFail($id);
        $freelancer->with('bids', 'project_assignment')->get();
        return view('freelancer.bidhistory',compact('freelancer'));
    }
    public function revenue($id){
        $freelancer = Freelancer::findOrFail($id);
        $freelancer->with('bids','project_assignment')->get();
        $pdf = Pdf::loadView('freelancer.revenue',compact('freelancer'));
        return $pdf->download('Freelancer_earning.pdf');
    }
    public function earning($id){
        $freelancer = Freelancer::findOrFail($id)
                    ->with('bids','project_assignment')
                    ->get();
        return Excel::download(new FreelancerEarning($freelancer), 'Freelancer_earning.csv');
    }
}
