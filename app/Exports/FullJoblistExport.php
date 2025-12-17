<?php

namespace App\Exports;

use App\Models\Joblist;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FullJoblistExport implements FromCollection,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Joblist::all();
    }
    public function headings(): array
    {
      return  [
            'ID',
            'Job ID',
            'Job Title',
            'Job Description',
            'Budget',
            'Deadline',
            'Category',
            'Skills',
            'Country_id',
            'Location_id',
            'Job Type',
            'Client_id',
            'Max Bids',
            'Available Bids',
            'Status'
        ];
    }
}
