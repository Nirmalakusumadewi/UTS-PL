<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - GIS Lansia</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            display: flex;
            background: #f1f5f9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #1e293b, #0f172a);
            color: white;
            padding: 20px;
            position: fixed;
        }

        .sidebar h2 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #38bdf8;
        }

        .sidebar a {
            display: block;
            padding: 10px 12px;
            margin-bottom: 8px;
            color: #e2e8f0;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #334155;
            transform: translateX(5px);
        }

        /* CONTENT */
        .content {
            margin-left: 240px;
            padding: 25px;
            width: 100%;
        }

        /* HEADER */
        .header {
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 22px;
            color: #0f172a;
        }

        /* CARD STAT */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 5px solid #38bdf8;
        }

        .card h3 {
            font-size: 14px;
            color: #64748b;
        }

        .card p {
            font-size: 22px;
            font-weight: bold;
            margin-top: 5px;
            color: #0f172a;
        }

        /* MAP */
        .map-box {
            background: white;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        #map {
            height: 450px;
            border-radius: 10px;
        }

    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>GIS Lansia</h2>

    <a href="/admin">📊 Dashboard</a>
    <a href="/admin/lansia">👵 Lansia</a>
    <a href="/admin/pengguna">👤 Pengguna</a>
    <a href="/admin/roles">🔐 Peran & Izin</a>
    <a href="/logout">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- HEADER -->
    <div class="header">
        <h2>Dashboard Admin</h2>
    </div>

    <!-- STATISTIK -->
    <div class="cards">

        <div class="card">
            <h3>Konfirmasi</h3>
            <p>{{ $konfirmasi }}</p>
        </div>

        <div class="card">
            <h3>Menunggu</h3>
            <p>{{ $menunggu }}</p>
        </div>

        <div class="card">
            <h3>Ditolak</h3>
            <p>{{ $ditolak }}</p>
        </div>

        <div class="card">
            <h3>Meninggal</h3>
            <p>{{ $meninggal }}</p>
        </div>

    </div>

    <!-- MAP -->
    <div class="map-box">
        <div id="map"></div>
    </div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    var map = L.map('map').setView([-8.5833, 116.1167], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var data = @json($maps);

    data.forEach(function(m) {
        if (m.latitude && m.longitude) {
            L.marker([m.latitude, m.longitude])
                .addTo(map)
                .bindPopup("<b>" + m.nama + "</b><br>Status: " + m.status);
        }
    });
</script>

</body>
</html> 