<?php

namespace App\Imports;

use App\Models\Client;
use App\Models\Country;
use App\Models\joblist;
use App\Models\Location;
use Maatwebsite\Excel\Concerns\ToModel;

class JobImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $country = Country::where('name',$row[7])->pluck('id');
        $location = Location::where('name',$row[8])->pluck('id');
        $client = Client::where('name', $row[10])->pluck('id');
        return new joblist([
            'job_id' => $row[0],
            'job_title' => $row[1],
            'job_description' => $row[2],
            'budget' => $row[3],
            'deadline' => $row[4],
            'category' => $row[5],
            'skills' => $row[6],
            'country_id' => $country[0],
            'location_id' => $location[0],
            'job_type' => $row[9],
            'client_id' => $client[0],
            'max_bids' => $row[11],
            'available_bids' => $row[12]
        ]);
    }
}
