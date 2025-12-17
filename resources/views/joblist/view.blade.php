@extends('layout.base')
@section('title', 'Joblist')
@section('main')
<div class="m-3 p-2">
    <a href="logout" class="btn btn-danger">LOGOUT</a>
</div>
    <div class="container">
        <x-SessionComponent/>
        <div class="card mt-5">
            <div class="card-header bg-dark text-white">
                <h3 class="text-center">Job List</h3>
            </div>
            @if (auth()->user()->role == 'Admin')
                <form action="{{route('joblist_import')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row m-3">
                        <div class="col-8">
                            <label for="jobimport" class="form-label">Job Import: </label>
                            <input type="file" name="jobimport" id="jobimport" class="form-control">
                            @error('jobimport')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="col-2 text-center mt-4">
                            <button class="btn btn-success">Import</button>
                        </div>
                    </div>
                </form>
            @endif
            <div class="row m-3">
                @php
                    $categories = ['Web Development', 'Graphic Design', 'Writing', 'Marketing'];
                @endphp
                <div class="col-4">
                    <label for="category" class="form-label">Filter By Category: </label>
                    <select name="category" id="category" class="form-select">
                        <option value="">--Select Category--</option>
                        @foreach ($categories as $category )
                            <option value="{{$category}}" @selected($category == old('category'))>{{$category}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4">
                    <label for="location_id" class="form-label">Filter By Location: </label>
                    <select name="location_id" id="location_id" class="form-select">
                        <option value="">--Select Location--</option>
                        @foreach ($locations as $location )
                            <option value="{{$location->id}}" @selected($location->id == old('location_id'))>{{$location->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4">
                    <label for="available_bids" class="form-label"> Available Bids: </label>
                    <input type="number" name="available_bids" id="available_bids" value="{{old('available_bids')}}" class="form-control">
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-stripped">
                    <thead class="table-primary">
                        <tr>
                            <th>S.NO</th>
                            <th>Job Title</th>
                            <th>Budget</th>
                            <th>Deadline</th>
                            <th>Category</th>
                            <th>Client</th>
                            <th>Total Bids</th>
                            <th>Available Bids</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="filterData">
                        @include('joblist.listpartial')
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function(){
            $.ajaxSetup({
                headers : {
                    'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content')
                }
            })

            $('#category,#location_id,#available_bids').on('input', function(){
                let category = $('#category').val() || '';
                let location_id = $('#location_id').val() || '';
                let available_bids = $('#available_bids').val() || 0;

                $.ajax({
                    url : "{{route('filterData')}}",
                    method : "GET",
                    data: {category, location_id, available_bids},
                    success: function(data){
                        $('#filterData').html(data)
                    }
                })
            });
        });
    </script>
@endpush
