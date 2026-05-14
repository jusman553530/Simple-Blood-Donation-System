<?php

namespace App\Http\Controllers;

use App\Models\BloodDonation;
use Barryvdh\DomPDF\Facade\Pdf;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Http\Request;

class BloodReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalRecords = BloodDonation::count();
        $totalBags = BloodDonation::sum('bags');
        $availableBags = BloodDonation::where('status', 'available')->sum('bags');
        $usedBags = BloodDonation::where('status', 'used')->sum('bags');
        $expiredBags = BloodDonation::where('status', 'expired')->sum('bags');

        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $bloodTypeSummary = [];

        foreach ($bloodTypes as $type) {
            $typeRecords = BloodDonation::where('blood_type', $type);
            
            $bloodTypeSummary[$type] = [
                'total_bags' => $typeRecords->sum('bags'),
                'available' => $typeRecords->where('status', 'available')->sum('bags'),
                'used' => $typeRecords->where('status', 'used')->sum('bags'),
                'expired' => $typeRecords->where('status', 'expired')->sum('bags'),
            ];
        }

        return view('blood-reports.index', compact(
            'totalRecords',
            'totalBags',
            'availableBags',
            'usedBags',
            'expiredBags',
            'bloodTypeSummary'
        ));
    }

    public function downloadPDF()
    {
        $totalRecords = BloodDonation::count();
        $totalBags = BloodDonation::sum('bags');
        $availableBags = BloodDonation::where('status', 'available')->sum('bags');
        $usedBags = BloodDonation::where('status', 'used')->sum('bags');
        $expiredBags = BloodDonation::where('status', 'expired')->sum('bags');

        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $bloodTypeSummary = [];

        foreach ($bloodTypes as $type) {
            $typeRecords = BloodDonation::where('blood_type', $type);
            
            $bloodTypeSummary[$type] = [
                'total_bags' => $typeRecords->sum('bags'),
                'available' => $typeRecords->where('status', 'available')->sum('bags'),
                'used' => $typeRecords->where('status', 'used')->sum('bags'),
                'expired' => $typeRecords->where('status', 'expired')->sum('bags'),
            ];
        }

        $pdf = PDF::loadView('blood-reports.pdf', compact(
            'totalRecords',
            'totalBags',
            'availableBags',
            'usedBags',
            'expiredBags',
            'bloodTypeSummary'
        ));

        return $pdf->download('blood-inventory-report-' . date('Y-m-d') . '.pdf');
    }

    public function downloadExcel()
    {
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $summary = [];

        foreach ($bloodTypes as $type) {
            $typeRecords = BloodDonation::where('blood_type', $type);
            
            $summary[] = [
                'Blood Type' => $type,
                'Total Bags' => $typeRecords->sum('bags'),
                'Available' => $typeRecords->where('status', 'available')->sum('bags'),
                'Used' => $typeRecords->where('status', 'used')->sum('bags'),
                'Expired' => $typeRecords->where('status', 'expired')->sum('bags'),
            ];
        }

        return (new FastExcel(collect($summary)))->download('blood-inventory-report-' . date('Y-m-d') . '.xlsx');
    }
}