<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Blood Donation Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">Record #{{ $bloodDonation->id }}</h3>
                        <div>
                            <a href="{{ route('blood-donations.edit', $bloodDonation) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">
                                Edit
                            </a>
                            <a href="{{ route('blood-donations.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Back
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="border rounded-lg p-4">
                            <h4 class="font-semibold text-gray-600">Donor Information</h4>
                            <p class="text-lg font-bold">{{ $bloodDonation->donor_name }}</p>
                            <p>Blood Type: <span class="font-bold text-red-600">{{ $bloodDonation->blood_type }}</span></p>
                        </div>

                        <div class="border rounded-lg p-4">
                            <h4 class="font-semibold text-gray-600">Donation Details</h4>
                            <p>Quantity: <span class="font-bold">{{ $bloodDonation->quantity_ml }} ml</span></p>
                            <p>Bags: <span class="font-bold">{{ $bloodDonation->bags }}</span></p>
                            <p>Donation Date: <span class="font-bold">{{ $bloodDonation->donation_date->format('F d, Y') }}</span></p>
                            @if($bloodDonation->expiry_date)
                                <p>Expiry Date: <span class="font-bold">{{ $bloodDonation->expiry_date->format('F d, Y') }}</span></p>
                            @endif
                        </div>

                        <div class="border rounded-lg p-4">
                            <h4 class="font-semibold text-gray-600">Status</h4>
                            <span class="px-3 py-1 rounded text-lg font-bold
                                @if($bloodDonation->status == 'available') bg-green-100 text-green-800
                                @elseif($bloodDonation->status == 'used') bg-blue-100 text-blue-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($bloodDonation->status) }}
                            </span>
                        </div>

                        @if($bloodDonation->hospital)
                        <div class="border rounded-lg p-4">
                            <h4 class="font-semibold text-gray-600">Hospital</h4>
                            <p class="font-bold">{{ $bloodDonation->hospital }}</p>
                        </div>
                        @endif

                        @if($bloodDonation->notes)
                        <div class="border rounded-lg p-4 col-span-2">
                            <h4 class="font-semibold text-gray-600">Notes</h4>
                            <p>{{ $bloodDonation->notes }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="mt-6 border-t pt-4">
                        <p class="text-sm text-gray-500">
                            Created: {{ $bloodDonation->created_at->format('F d, Y H:i') }} | 
                            Last Updated: {{ $bloodDonation->updated_at->format('F d, Y H:i') }}
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>