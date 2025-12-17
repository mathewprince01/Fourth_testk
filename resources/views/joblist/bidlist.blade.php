@extends('layout.base')
@section('title', 'Bid list')
@section('main')
    <div class="m-3 p-2">
        <a href="logout" class="btn btn-danger">LOGOUT</a>
    </div>
    <div class="container">
        <div class="card m-5">
            <div class="card-header bg-dark text-white">
                <h3 class="text-center"> Bid List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>S.NO</th>
                            <th>Freelancer Name</th>
                            <th>Job Title</th>
                            <th>budget</th>
                            <th>Bid Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($joblist->bids as $bid)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$bid->freelancer->name}}</td>
                                <td>{{$joblist->job_title}}</td>
                                <td>{{$joblist->budget}}</td>
                                <td>{{$bid->bid_amount}}</td>
                                <td>
                                    @if (empty($joblist->project_assignment))
                                        @if (auth()->user()->role == 'Client')
                                            <form action="{{route('assignJob')}}" method="POST">
                                                @csrf
                                                <input type="hidden" name="joblist_id" value="{{$joblist->id}}">
                                                <input type="hidden" name="freelancer_id" value="{{$bid->freelancer_id}}">
                                                <button class="btn btn-primary">Assign Job</button>
                                            </form>
                                        @endif
                                    @elseif ($joblist->project_assignment->freelancer_id == $bid->freelancer_id)
                                        <a class="btn btn-success">Accepted</a>
                                    @else
                                        <a class="btn btn-danger">Rejected</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
