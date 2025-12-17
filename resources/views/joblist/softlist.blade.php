@extends('layout.base')
@section('title', 'Joblist')
@section('main')
    <div class="container">
        <div class="card mt-5">
            <div class="card-header bg-dark">
                <h3 class="text-center text-white">Job List(Trashed)</h3>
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
                    <tbody>
                        @foreach ($joblists as $joblist )
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$joblist->job_title}}</td>
                                <td>{{$joblist->budget}}</td>
                                <td>{{date_format(date_create($joblist->deadline),'d-M-Y')}}</td>
                                <td>{{$joblist->category}}</td>
                                <td>{{$joblist->client->name}}</td>
                                <td>{{$joblist->max_bids}}</td>
                                <td>{{$joblist->available_bids}}</td>
                                <td class="d-flex gap-2">
                                    <a href="{{route('joblist_restore',$joblist->id)}}" class="btn btn-success">Restore</a>
                                    <form action="{{route('joblist_forcedelete',$joblist->id)}}" method="post" onsubmit="return confirm('Are you Sure to delete permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
