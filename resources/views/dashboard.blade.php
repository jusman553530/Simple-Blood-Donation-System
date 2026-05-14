<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Welcome to Blood Donation Management System</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <a href="{{ route('blood-donations.index') }}" class="block p-6 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition">
                            <h4 class="text-xl font-bold text-red-700">Manage Blood</h4>
                            <p class="text-red-600 mt-2">Add, edit, view, and delete blood donation records</p>
                        </a>
                        
                        <a href="{{ route('blood-reports.index') }}" class="block p-6 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition">
                            <h4 class="text-xl font-bold text-blue-700">Blood Reports</h4>
                            <p class="text-blue-600 mt-2">View summaries and generate PDF/Excel reports</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>