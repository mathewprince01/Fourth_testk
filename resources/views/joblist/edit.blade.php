@extends('layout.base')
@section('title', 'Update Job')
@section('main')
    <div class="container">
        <div class="card mt-5 p-2">
            <div class="card-header bg-secondary">
                <h3 class="text-center">Job Edit Form</h3>
            </div>
            <div class="card-body">
                <form action="{{route('joblist.update',$joblist->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label for="job_title" class="form-label">Job Title: </label>
                            <input type="text" name="job_title" id="job_title" value="{{old('job_title',$joblist->job_title)}}" class="form-control">
                            @error('job_title')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="job_description" class="form-label">Job Description: </label>
                            <textarea name="job_description" id="job_description" class="form-control" rows="2">{{old('job_description',$joblist->job_description)}}</textarea>
                            @error('job_description')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label for="budget" class="form-label">Budget: </label>
                                <input type="number" name="budget" id="budget" value="{{old('budget',$joblist->budget)}}" class="form-control">
                                @error('budget')
                                    <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="col-4">
                                <label for="deadline" class="form-label">Deadline: </label>
                                <input type="date" name="deadline" id="deadline" value="{{old('deadline',$joblist->deadline)}}" class="form-control">
                                @error('deadline')
                                    <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>
                        </div>
                        @php
                            $categories = ['Web Development', 'Graphic Design', 'Writing', 'Marketing'];
                        @endphp
                        <div class="col-8 mb-3">
                            <label for="category" class="form-label">Category: </label>
                            <select name="category" id="category" class="form-select">
                                <option value="">--Select Category--</option>
                                @foreach ($categories as $category)
                                    <option value="{{$category}}" @selected($category == old('category',$joblist->category))>{{$category}}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="col-8 mb-3">
                            <label for="skills" class="form-label">Skills Required: </label>
                            <select name="skills[]" id="skills" class="form-select" multiple>
                                <option value="">--Select Skills--</option>
                                @foreach ($skills as $skill)
                                    <option value="{{$skill->skills}}" @selected(in_array($skill->skills , old('skills',$joblist->skills)))>{{$skill->skills}}</option>
                                @endforeach
                            </select>
                            @error('skills')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="col-8 mb-3">
                            <label for="country_id" class="form-label">Country: </label>
                            <select name="country_id" id="country_id" class="form-select">
                                <option value="">--Select Country--</option>
                                @foreach ($countries as $country)
                                    <option value="{{$country->id}}" @selected($country->id == old('country_id',$joblist->country_id))>{{$country->name}}</option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="col-8 mb-3">
                            <label for="location_id" class="form-label"> Location: </label>
                            <select name="location_id" id="location_id" class="form-select">
                                <option value="">--Select Location--</option>
                            </select>
                            @error('location_id')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        @php
                            $job_types = ['Fixed Price', 'Hourly'];
                        @endphp
                        <div class="col-8 mb-3">
                            <label for="job_type" class="form-label">Job Type: </label>
                            <select name="job_type" id="job_type" class="form-select">
                                <option value="">--Select job Type--</option>
                                @foreach ($job_types as $job_type)
                                    <option value="{{$job_type}}" @selected($job_type == old('job_type',$joblist->job_type))>{{$job_type}}</option>
                                @endforeach
                            </select>
                            @error('job_type')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="job_attachment" class="form-label">Job Attachment: </label>
                            <input type="file" name="job_attachment" id="job_attachment" class="form-control">
                            @error('job_attachment')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="col-8 mb-3">
                            <label for="client_id" class="form-label"> Client: </label>
                            <select name="client_id" id="client_id" class="form-select">
                                <option value="">--Select client--</option>
                                @foreach ($clients as $client)
                                    <option value="{{$client->id}}" @selected($client->id == old('client_id',$joblist->client_id))>{{$client->name}}</option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="col-6 mb-3">
                            <label for="max_bids" class="form-label"> Max Bids: </label>
                            <input type="number" name="max_bids" id="max_bids" value="{{old('max_bids',$joblist->max_bids)}}" class="form-control">
                            @error('max_bids')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="text-center p-2">
                            <button class="btn btn-primary">Save</button>
                        </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function(){
            $(document).on('change', '#country_id', function(){
                let country_id = $(this).val();
                let location_id = "{{old('location_id',$joblist->location_id)}}";

                $.ajax({
                    url: "{{route('getLocation')}}",
                    method : "GET",
                    data : {country_id, location_id},
                    success : function(data){
                        $('#location_id').html(data);
                        $('#location_id').val(location_id);
                    }
                })
            });
            let country = $('#country_id').val();
            if(country){
                $('#country_id').trigger('change');
            }
        });
    </script>
@endpush
