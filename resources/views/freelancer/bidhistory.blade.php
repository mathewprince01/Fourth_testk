@extends('layout.base')
@section('title', 'Bid History')
@section('main')
    <div class="m-3 p-2">
        <a href="/logout" class="btn btn-danger">LOGOUT</a>
    </div>
    <div class="container">
        <div class="card m-5">
            <div class="card-header bg-dark text-white">
                <h3 class="text-center p-2"> Bid History</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>S.NO</th>
                            <th>Freelancer Name</th>
                            <th>Job Title</th>
                            <th>Budget</th>
                            <th>Bid Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($freelancer->bids as $bid )
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$freelancer->name}}</td>
                                <td>{{$bid->joblist->job_title}}</td>
                                <td>{{$bid->joblist->budget}}</td>
                                <td>{{$bid->bid_amount}}</td>
                                <td>{{$bid->status}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
