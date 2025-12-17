<?php

namespace App\Exports;

use App\Models\Freelancer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FreelancerEarning implements FromCollection,WithHeadings,WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public $freelancer;
    public function __construct($freelancer)
    {
        $this->freelancer = $freelancer;
    }
    public function collection()
    {
        return Freelancer::all();
    }
    public function headings(): array
    {
        return [
            'Freelancer Name',
            'Total Earnings',
        ];
    }
    public function map($freelancer): array
    {
        return [
            $freelancer->name,
            $freelancer->bids->sum('bid_amount'),
        ];
    }
}
