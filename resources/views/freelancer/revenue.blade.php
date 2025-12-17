<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Freelancer Revenue Report</title>
    <style>
        h2{
            text-align: center;
        }
        table{
            border-collapse: collapse;
            width: 100%;
            margin: 20px;
            text-align: center;
        }
        th,tr,td{
            border: 2px solid black;
            padding: 15px;
        }
    </style>
</head>
<body>
    <h2>Revenue Report</h2>
    <table>
        <tr>
            <th>Freelancer Name</th>
            <th>Earnings</th>
            <th>Assigned Jobs</th>
        </tr>
        <tbody>
            <tr>
                <td>{{$freelancer->name}}</td>
                <td>{{$freelancer->bids->sum('bid_amount')}}</td>
                <td>
                    @foreach ($freelancer->bids as $bid)
                        {{$bid->joblist->job_title}},
                    @endforeach
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>
