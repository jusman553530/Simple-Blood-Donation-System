<?php

namespace App\Http\Controllers;

use App\Models\BloodDonation;
use Illuminate\Http\Request;

class BloodDonationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $bloodDonations = BloodDonation::latest()->paginate(10);
        return view('blood-donations.index', compact('bloodDonations'));
    }

    public function create()
    {
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        return view('blood-donations.create', compact('bloodTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'quantity_ml' => 'required|integer|min:100|max:1000',
            'bags' => 'required|integer|min:1|max:10',
            'status' => 'required|in:available,used,expired',
            'donation_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:donation_date',
            'hospital' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        BloodDonation::create($validated);

        return redirect()->route('blood-donations.index')
            ->with('success', 'Blood donation record added successfully.');
    }

    public function show(BloodDonation $bloodDonation)
    {
        return view('blood-donations.show', compact('bloodDonation'));
    }

    public function edit(BloodDonation $bloodDonation)
    {
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        return view('blood-donations.edit', compact('bloodDonation', 'bloodTypes'));
    }

    public function update(Request $request, BloodDonation $bloodDonation)
    {
        $validated = $request->validate([
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'quantity_ml' => 'required|integer|min:100|max:1000',
            'bags' => 'required|integer|min:1|max:10',
            'status' => 'required|in:available,used,expired',
            'donation_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:donation_date',
            'hospital' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $bloodDonation->update($validated);

        return redirect()->route('blood-donations.index')
            ->with('success', 'Blood donation record updated successfully.');
    }

    public function destroy(BloodDonation $bloodDonation)
    {
        $bloodDonation->delete();

        return redirect()->route('blood-donations.index')
            ->with('success', 'Blood donation record deleted successfully.');
    }
}