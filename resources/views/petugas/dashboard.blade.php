<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Petugas - GIS Lansia</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            background: #f3f4f6;
        }

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            background: linear-gradient(180deg, #1e3a8a, #2563eb);
            height: 100vh;
            padding: 20px;
            color: white;
        }

        .sidebar h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            text-decoration: none;
            margin-bottom: 8px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 20px;
        }

        /* CARD */
        .cards {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .card {
            flex: 1;
            min-width: 180px;
            padding: 15px;
            border-radius: 12px;
            color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .blue { background: #3b82f6; }
        .green { background: #10b981; }
        .red { background: #ef4444; }
        .gray { background: #6b7280; }

        .card h3 {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .card h1 {
            margin: 5px 0 0;
            font-size: 28px;
        }

        /* MAP */
        #map {
            height: 450px;
            margin-top: 20px;
            border-radius: 12px;
            border: 2px solid #ddd;
        }

        .title {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>GIS Lansia - Petugas</h2>

    <a href="/petugas">🏠 Dashboard</a>
    <a href="/petugas/lansia">👵 Data Lansia</a>
    <a href="/logout">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <h2 class="title">Dashboard Petugas</h2>

    <!-- STATISTIK -->
    <div class="cards">

        <div class="card blue">
            <h3>Menunggu</h3>
            <h1>{{ $menunggu }}</h1>
        </div>

        <div class="card green">
            <h3>Dikonfirmasi</h3>
            <h1>{{ $dikonfirmasi }}</h1>
        </div>

        <div class="card red">
            <h3>Ditolak</h3>
            <h1>{{ $ditolak }}</h1>
        </div>

        <div class="card gray">
            <h3>Meninggal</h3>
            <h1>{{ $meninggal }}</h1>
        </div>

    </div>

    <!-- MAP -->
    <div id="map"></div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    var map = L.map('map').setView([-8.5, 116.2], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var data = @json($maps);

    data.forEach(function(m) {
        if (m.latitude && m.longitude) {
            L.marker([m.latitude, m.longitude])
                .addTo(map)
                .bindPopup(
                    "<b>" + m.nama + "</b><br>Status: " + m.status
                );
        }
    });
</script>

</body>
</html>