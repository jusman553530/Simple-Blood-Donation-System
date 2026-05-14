<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Blood Donations') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Blood Donation Records</h3>
                        <a href="{{ route('blood-donations.create') }}" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Add New Record
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 border">ID</th>
                                    <th class="px-4 py-2 border">Donor Name</th>
                                    <th class="px-4 py-2 border">Blood Type</th>
                                    <th class="px-4 py-2 border">Bags</th>
                                    <th class="px-4 py-2 border">Status</th>
                                    <th class="px-4 py-2 border">Donation Date</th>
                                    <th class="px-4 py-2 border">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bloodDonations as $donation)
                                    <tr>
                                        <td class="px-4 py-2 border">{{ $donation->id }}</td>
                                        <td class="px-4 py-2 border">{{ $donation->donor_name }}</td>
                                        <td class="px-4 py-2 border">{{ $donation->blood_type }}</td>
                                        <td class="px-4 py-2 border">{{ $donation->bags }}</td>
                                        <td class="px-4 py-2 border">
                                            <span class="px-2 py-1 rounded text-sm 
                                                @if($donation->status == 'available') bg-green-100 text-green-800
                                                @elseif($donation->status == 'used') bg-blue-100 text-blue-800
                                                @else bg-red-100 text-red-800
                                                @endif">
                                                {{ ucfirst($donation->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 border">{{ $donation->donation_date->format('Y-m-d') }}</td>
                                        <td class="px-4 py-2 border">
                                            <a href="{{ route('blood-donations.show', $donation) }}" class="text-blue-600 hover:text-blue-900 mr-2">View</a>
                                            <a href="{{ route('blood-donations.edit', $donation) }}" class="text-green-600 hover:text-green-900 mr-2">Edit</a>
                                            <form action="{{ route('blood-donations.destroy', $donation) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this record?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-2 border text-center">No blood donation records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $bloodDonations->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>