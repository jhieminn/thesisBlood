@extends('layouts.app')

@section('title', 'Blood Bank Inventory')

@section('content')
<div class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-6xl mx-auto">

        <!-- Header -->
        <h1 class="text-3xl font-bold text-red-600 mb-10 text-center">Blood Bank Inventory</h1>

        <!-- Blood Types Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-8">
            @foreach($bloods as $blood)
                <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-2xl transition">

                    <!-- Blood Drop Icon -->
                    <div class="relative w-16 h-20 mx-auto">
                        <div class="w-16 h-20 bg-red-600 rounded-b-full relative overflow-hidden">
                            <!-- Fill level: shrink depending on units -->
                            <div class="absolute bottom-0 left-0 w-full bg-gray-200"
                                 style="height: {{ max(0, 100 - $blood->units_available * 5) }}%"></div>
                        </div>
                        <span class="absolute -top-5 left-1/2 transform -translate-x-1/2 bg-white text-red-600 font-bold px-2 py-1 rounded-full shadow text-sm">
                            {{ $blood->blood_type }}
                        </span>
                    </div>

                    <!-- Units left -->
                    <p class="mt-6 text-xl font-bold text-gray-800">{{ $blood->units_available }} Bags</p>

                </div>
            @endforeach
        </div>

    </div>
</div>
@endsection
