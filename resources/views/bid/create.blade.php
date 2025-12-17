@extends('layout.base')
@section('title', 'Create Job')
@section('main')
    <div class="container">
        <x-SessionComponent/>
        <div class="card m-3">
            <div class="card-header bg-light">
                <h3 class="text-center">Bidding</h3>
            </div>
            <div class="card-body">
                <form action="{{route('bid.store')}}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="joblist_id" class="form-label">Select Job: </label>
                        <select name="joblist_id" id="joblist_id" class="form-select">
                            <option value="">--Select Job--</option>
                            @foreach ($joblists as $id=>$joblist)
                                <option value="{{$id}}" @selected($id == old('joblist_id'))>{{$joblist}}</option>
                            @endforeach
                        </select>
                    </div>
                    <table class="table table-bordered text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>Job ID</th>
                                <th>Job Title</th>
                                <th>Budget</th>
                                <th>Skills Required</th>
                                <th>Job Type</th>
                                <th>Available Bids</th>
                            </tr>
                        </thead>
                        <tbody id="partial">

                        </tbody>
                    </table>
                    <div class="col-6 mb-3">
                        <label for="bid_amount" class="form-label"> Bid Amount: </label>
                        <input type="number" name="bid_amount" id="bid_amount" value="{{old('bid_amount')}}" class="form-control">
                        @error('bid_amount')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="col-8 mb-3">
                        <label for="proposal" class="form-label"> Proposal: </label>
                        <textarea name="proposal" id="proposal"  rows="2" class="form-control">{{old('proposal')}}</textarea>
                        @error('proposal')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="col-6 mb-3 hours">
                        <label for="estimated_hours" class="form-label"> Estimated Hours: </label>
                        <input type="number" name="estimated_hours" id="estimated_hours" value="{{old('estimated_hours')}}" class="form-control">
                        @error('estimated_hours')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="col-8 mb-3">
                        <label for="freelancer_id" class="form-label">Freelancer: </label>
                        <select name="freelancer_id" id="freelancer_id" class="form-select">
                            <option value="">--Select Freelancer--</option>
                            @foreach ($freelancers as $freelancer)
                                <option value="{{$freelancer->id}}" @selected($freelancer->id == old('freelancer_id'))>{{$freelancer->name}}</option>
                            @endforeach
                        </select>
                        @error('freelancer_id')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="text-center">
                        <button class="btn btn-success">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function(){
            $('#joblist_id').on('change', function(){
                let joblist_id = $(this).val();
                $.ajax({
                    url: "{{route('getJobDetails')}}",
                    method : "GET",
                    data : {joblist_id},
                    success : function(data){
                        $('#partial').html(data);
                        if('#job_type' == 'Hourly'){
                            $('.hours').show();
                            $('#estimated_hours').attr('required',true)
                        }
                        else
                        {
                            $('.hours').hide();
                            $('#estimated_hours').removeAttr('required')
                        }
                    }
                })
            });
        });
    </script>
@endpush
