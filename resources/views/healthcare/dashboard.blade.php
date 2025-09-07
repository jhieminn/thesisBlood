@extends('layouts.app')

@section('title', 'Healthcare Page')

@section('content')
<div class="bg-gray-50 min-h-screen">

    <!-- Top Navigation Menu -->
    <nav class="bg-red-600 shadow">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-center space-x-6 py-4">
                <a href="{{ route('inventory') }}" class="text-white font-semibold hover:text-gray-200">Blood Bank Inventory</a>
                <a href="{{ route('donors.index') }}" class="text-white font-semibold hover:text-gray-200">Donor List</a>
                <a href="{{ route('hospitals.index') }}"class="text-white font-semibold hover:text-gray-200">Hospitals</a>
                <a href="{{ route('account.settings') }}" class="text-white font-semibold hover:text-gray-200">Account Settings</a>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="text-center py-10">
        <h1 class="text-4xl font-bold text-red-600">Healthcare Information Center</h1>
        <p class="mt-2 text-gray-600">Your one-stop hub for blood bank updates, donor campaigns, and awareness posters</p>
    </header>

    <!-- Posters / Designs Grid -->
    <main class="max-w-7xl mx-auto px-6 pb-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Poster 1 -->
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                <img src="{{ asset('images/poster1.jpg') }}" alt="Poster 1" class="w-full h-60 object-cover">
                <div class="p-4">
                    <h2 class="text-lg font-semibold text-gray-800">Blood Donation Awareness</h2>
                    <p class="text-sm text-gray-600 mt-2">Encouraging healthy individuals to donate and save lives.</p>
                </div>
            </div>

            <!-- Poster 2 -->
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                <img src="{{ asset('images/poster2.jpg') }}" alt="Poster 2" class="w-full h-60 object-cover">
                <div class="p-4">
                    <h2 class="text-lg font-semibold text-gray-800">Donor Recognition</h2>
                    <p class="text-sm text-gray-600 mt-2">Celebrating our dedicated blood donors for their generosity.</p>
                </div>
            </div>

            <!-- Poster 3 -->
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                <img src="{{ asset('images/poster3.jpg') }}" alt="Poster 3" class="w-full h-60 object-cover">
                <div class="p-4">
                    <h2 class="text-lg font-semibold text-gray-800">Health Tips</h2>
                    <p class="text-sm text-gray-600 mt-2">Stay hydrated, eat healthy, and get regular checkups.</p>
                </div>
            </div>

            <!-- Add more posters as needed -->
        </div>
    </main>

</div>
@endsection
