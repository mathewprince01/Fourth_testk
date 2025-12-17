@extends('layout.base')
@section('title', 'Freelancer list')
@section('main')
    <div class="m-3 p-2">
        <a href="/logout" class="btn btn-danger">LOGOUT</a>
    </div>
    <div class="container">
        <x-SessionComponent/>
        <div class="card m-5">
            <div class="card-header bg-dark text-white">
                <h3 class="text-center">Freelancer Dashboard</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>S.NO</th>
                            <th>Freelancer Name</th>
                            <th>Freelancer Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($freelancers as $freelancer)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$freelancer->name}}</td>
                                <td>{{$freelancer->email}}</td>
                                <td>
                                    <a href="{{route('bidHistory',$freelancer->id)}}" class="btn btn-info">Bid History</a>
                                    <a href="{{route('revenue',$freelancer->id)}}" class="btn btn-warning">Revenue</a>
                                    <a href="{{route('earning',$freelancer->id)}}" class="btn btn-success">Earning</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
