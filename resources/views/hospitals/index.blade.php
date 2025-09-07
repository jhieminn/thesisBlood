<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Blood Inventories</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map { height: 550px; }
        .leaflet-popup-content-wrapper {
            border-radius: 0.75rem; /* rounded-xl */
            padding: 0.5rem;
        }
        .leaflet-popup-content {
            margin: 0 !important;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center p-6">
    
    <!-- Header -->
    <h1 class="text-3xl font-bold text-red-600 mb-6 text-center">
         Rizal Provincial Hospital System Blood Inventory
    </h1>

    <!-- Map -->
    <div id="map" class="w-full max-w-6xl rounded-xl shadow-lg border border-gray-200"></div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Initialize map
        var map = L.map('map').setView([14.5251, 121.2], 10);

        // Tile Layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Add markers from database
        @foreach($hospitals as $hospital)
            L.marker([{{ $hospital->latitude }}, {{ $hospital->longitude }}]).addTo(map)
                .bindPopup(`
                    <div class="p-2">
                        <h2 class="text-lg font-bold text-red-600 mb-2">{{ $hospital->hospital_name }}</h2>
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            <div class="bg-red-50 p-2 rounded-lg shadow-sm">
                                <span class="font-semibold text-red-700">A:</span> {{ $hospital->supply_a }}
                            </div>
                            <div class="bg-red-50 p-2 rounded-lg shadow-sm">
                                <span class="font-semibold text-red-700">B:</span> {{ $hospital->supply_b }}
                            </div>
                            <div class="bg-red-50 p-2 rounded-lg shadow-sm">
                                <span class="font-semibold text-red-700">O:</span> {{ $hospital->supply_o }}
                            </div>
                            <div class="bg-red-50 p-2 rounded-lg shadow-sm">
                                <span class="font-semibold text-red-700">AB:</span> {{ $hospital->supply_ab }}
                            </div>
                        </div>
                    </div>
                `);
        @endforeach
    </script>
</body>
</html>
