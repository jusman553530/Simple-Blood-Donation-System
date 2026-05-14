<?php

namespace App\Exports;

use App\Models\BloodDonation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BloodReportExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return BloodDonation::with('donor')->get();
    }

    /**
    * @return array
    */
    public function headings(): array
    {
        return [
            'ID',
            'Donor Name',
            'Blood Type',
            'Bags',
            'Donation Date',
            'Expiry Date',
            'Status',
            'Hospital',
            'Created At'
        ];
    }

    /**
    * @param mixed $donation
    * @return array
    */
    public function map($donation): array
    {
        return [
            $donation->id,
            $donation->donor->name ?? 'N/A',
            $donation->blood_type,
            $donation->bags,
            $donation->donation_date,
            $donation->expiry_date,
            $donation->status,
            $donation->hospital,
            $donation->created_at->format('Y-m-d')
        ];
    }
}