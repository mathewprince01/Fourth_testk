<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        body{
            font-family: sans-serif;
        }
        th,td,tr{
            border: 1px solid black;
            padding: 15px;
        }
        table{
            border-collapse: collapse;
            margin-top: 30px;
            width: 100%;
            text-align: center;
        }
        h3{
            text-align: center;
        }
        thead{
            background-color: black;
            color: white;
        }
    </style>
    <title>Joblist Pdf</title>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h3>Job Summary</h3>
            </div>
            <div class="card-body">
                <h3>Job details</h3>
                <table class="table table-bordered">
                   <tr>
                    <th>Job ID</th><td>{{$joblist->job_id}}</td>
                   </tr>
                   <tr>
                    <th>Job Title</th><td>{{$joblist->job_title}}</td>
                   </tr>
                   <tr>
                    <th>Job Description</th><td>{{$joblist->job_description}}</td>
                   </tr>
                   <tr>
                    <th>Budget</th><td>{{$joblist->budget}}</td>
                   </tr>
                   <tr>
                    <th>deadline</th><td>{{date_format(date_create($joblist->deadline),'d-M-Y')}}</td>
                   </tr>
                   <tr>
                    <th>Client</th><td>{{$joblist->client->name}}</td>
                   </tr>
                   <tr>
                    <th>Skills</th><td>{{Arr::join($joblist->skills,',')}}</td>
                   </tr>
                </table>
            </div>
            <div class="card-header">
                <h3>Bid Summary</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Total Bids</th>
                            <th>Accepted Bid</th>
                            <th>Freelancer Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $project_assigned = $joblist->bids->firstwhere('status','Accepted');
                        @endphp
                            <tr>
                                <td>{{$joblist->bids->count('id')}}</td>
                                <td>{{$project_assigned?$project_assigned->bid_amount :'N\A'}}</td>
                                <td>{{$project_assigned?$project_assigned->freelancer->name:'N\A'}}</td>
                                <td>{{$joblist->status}}</td>
                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
