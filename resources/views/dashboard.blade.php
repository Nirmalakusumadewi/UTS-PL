<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="p-6">

        <!-- MENU -->
        <div class="mb-4 space-x-2">
            <a href="/admin" class="px-3 py-2 bg-blue-600 text-white rounded">Dashboard</a>
            <a href="/admin/lansia" class="px-3 py-2 bg-green-600 text-white rounded">Lansia</a>
            <a href="/logout" class="px-3 py-2 bg-red-600 text-white rounded">Logout</a>
        </div>

        <!-- STATISTIK -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

            <div class="bg-white p-4 rounded shadow">
                Konfirmasi
                <div class="text-xl font-bold">{{ $konfirmasi ?? 0 }}</div>
            </div>

            <div class="bg-white p-4 rounded shadow">
                Menunggu
                <div class="text-xl font-bold">{{ $menunggu ?? 0 }}</div>
            </div>

            <div class="bg-white p-4 rounded shadow">
                Ditolak
                <div class="text-xl font-bold">{{ $ditolak ?? 0 }}</div>
            </div>

            <div class="bg-white p-4 rounded shadow">
                Meninggal
                <div class="text-xl font-bold">{{ $meninggal ?? 0 }}</div>
            </div>

        </div>

        <!-- MAP -->
        <div class="bg-white p-4 rounded shadow">
            <div id="map" style="height: 400px;"></div>
        </div>

    </div>

    <!-- LEAFLET -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        var map = L.map('map').setView([-7.25, 112.75], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        var data = @json($maps ?? []);

        data.forEach(function(m) {
            if (m.latitude && m.longitude) {
                L.marker([m.latitude, m.longitude])
                    .addTo(map)
                    .bindPopup(m.nama);
            }
        });
    </script>

</x-app-layout>