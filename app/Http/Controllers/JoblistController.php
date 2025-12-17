<?php

namespace App\Http\Controllers;

use App\Exports\FullJoblistExport;
use App\Imports\JobImport;
use App\Models\Client;
use App\Models\Country;
use App\Models\Joblist;
use App\Models\Location;
use App\Models\Skills;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class JoblistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Joblist::with('bids');
        $user = Auth::user();
        if($user->role == 'Client'){
            $client = Client::where('user_id', $user->id)->first();
            $query->where('client_id', $client->id);
        }
        $joblists = $query->get();
        $locations = Location::all();
        return view('joblist.view',compact('joblists','locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::all();
        $clients = Client::all();
        $skills = Skills::all();
        return view('joblist.create',compact('countries', 'clients', 'skills'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validData = $request->validate([
            'job_title' => 'required|regex:/^[A-Za-z\s]+$/|max:100',
            'job_description' => 'required|max:500',
            'budget' => 'required|numeric|min:10',
            'deadline' => 'required|date|after:today',
            'category' => 'required',
            'skills' => 'required|min:1|max:5|array',
            'country_id' => 'required',
            'location_id' => 'required',
            'job_type' => 'required',
            'job_attachment' => 'file|mimes:pdf,docx|max:1024',
            'client_id' => 'required',
            'max_bids' => 'required|numeric|min:1|max:10'
        ]);
        do{
            $id = rand(10000,99999);
            $job_id = 'JOB-'.$id;
        }while(Joblist::where('job_id', $job_id)->exists());
        if($request->has('job_attachment')){
            $job_attachment = $request->file('job_attachment')->store('job_attachments','public');
        }
        $job = collect($validData)->except('job_attachment')->toArray();
        $job['job_id'] = $job_id;
        $job['job_attachment'] = $job_attachment;
        $job['available_bids'] = $validData['max_bids'];
        Joblist::create($job);

        return redirect()->route('joblist.index')->with('success', 'New Job Added Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Joblist $joblist)
    {
        $joblist->with('bids','project_assignment','client')->get();
        $pdf = Pdf::loadView('joblist.show',compact('joblist'));
        return $pdf->download('Joblist.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $joblist = Joblist::find($id);
        $countries = Country::all();
        $clients = Client::all();
        $skills = Skills::all();
        return view('joblist.edit',compact('joblist','countries','clients','skills'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Joblist $joblist)
    {
        $validData = $request->validate([
            'job_title' => 'required|regex:/^[A-Za-z\s]+$/|max:100',
            'job_description' => 'required|max:500',
            'budget' => 'required|numeric|min:10',
            'deadline' => 'required|date|after:today',
            'category' => 'required',
            'skills' => 'required|min:1|max:5|array',
            'country_id' => 'required',
            'location_id' => 'required',
            'job_type' => 'required',
            'job_attachment' => 'file|mimes:pdf,docx|max:1024',
            'client_id' => 'required',
            'max_bids' => 'required|numeric|min:1|max:10'
        ]);

        if($request->has('job_attachment')){
            Storage::disk('public')->delete($joblist->job_attachment);
            $job_attachment = $request->file('job_attachment')->store('job_attachments', 'public');
        }
        else
        {
            $job_attachment = $joblist->job_attachment;
        }
        $job = collect($validData)->except('job_attachment')->toArray();
        $job['job_attachment'] = $job_attachment;
        $job['available_bids'] = $validData['max_bids'];
        $joblist->update($job);

        return redirect()->route('joblist.index')->with('success', 'Job Details Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Joblist $joblist)
    {
        $joblist->delete();
        return back()->with('success', 'Job Details Moved to Trash');
    }
    public function softDeleted(){
        $joblists = Joblist::onlyTrashed()->get();
        return view('joblist.softlist',compact('joblists'));
    }
    public function restore($id){
        $joblist = Joblist::onlyTrashed()->find($id);
        $joblist->restore();
        return redirect()->route('joblist.index')->with('success', 'Job Details Restored Successfully!');
    }
    public function forceDelete($id){
        $joblist = Joblist::onlyTrashed()->find($id);
        $joblist->forceDelete();
        return redirect()->route('joblist.index')->with('success', 'Job Details Removed Permanently');
    }

    public function getLocation(Request $request){
        $locations = Location::where('country_id', $request->country_id)->get();
        $options = "<option value=''>--Select Location--</option>";
        foreach($locations as $location){
            $selected = ($location->id == $request->location_id)?'selected':'';
            $options .= "<option value='{$location->id}' {$selected}>{$location->name}</option>";
        }
        return $options;
    }

    public function filterData(Request $request){
        $query = Joblist::with('bids');

        if($request->category){
            $query->where('category', $request->category);
        }
        if($request->location_id){
            $query->where('location_id', $request->location_id);
        }
        if($request->available_bids){
            $query->where('available_bids','>=',$request->available_bids);
        }
        $joblists = $query->get();
        return view('joblist.listpartial',compact('joblists'));
    }

    public function getJobDetails(Request $request){
        $joblist = Joblist::where('id', $request->joblist_id)->first();
        $joblist->with('bids')->get();
        return view('bid.bidpartial',compact('joblist'));
    }
    public function getBidList(Joblist $joblist){
         $joblist->load('bids.freelancer','project_assignment');
        return view('joblist.bidlist',compact('joblist'));
    }

    public function joblistExport(){
        $joblist = Joblist::all();
        return Excel::download(new FullJoblistExport($joblist),'Full_joblist.csv');
    }
    public function joblistImport(Request $request){
        $request->validate([
            'jobimport' => 'required|file|mimes:xlsx,xls,csv|max:2000'
        ]);
        Excel::import(new JobImport, $request->file('jobimport'));
        return back()->with('success', 'Joblist Imported Successfully!');
    }
}
