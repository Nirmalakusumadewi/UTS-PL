<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Lansia
        </h2>
    </x-slot>

    <style>
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .btn {
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-blue { background: #2563eb; color: white; }
        .btn-green { background: #16a34a; color: white; }
        .btn-red { background: #dc2626; color: white; }

        .btn:hover {
            opacity: 0.85;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        th {
            background: #f3f4f6;
            text-align: left;
        }

        tr:hover {
            background: #f9fafb;
        }

        .status-menunggu { color: orange; font-weight: bold; }
        .status-oke { color: green; font-weight: bold; }
        .status-tolak { color: red; font-weight: bold; }
    </style>

    <div class="p-6">

        <div class="card">

            <!-- SEARCH + TAMBAH -->
            <div class="mb-4 flex gap-2 items-center">

                <form method="GET" class="flex gap-2">
                    <input type="text" name="search" placeholder="Cari nama..."
                           style="padding:8px;border:1px solid #ccc;border-radius:6px;">
                    <button class="btn btn-blue">Cari</button>
                </form>

                <a href="/admin/lansia/create" class="btn btn-green">
                    + Tambah Lansia
                </a>

            </div>

            <!-- TABLE -->
            <table>

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Umur</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($lansia as $l)
                <tr>

                    <td>{{ $l->nama }}</td>
                    <td>{{ $l->umur }}</td>

                    <td>
                        @if($l->status == 'menunggu')
                            <span class="status-menunggu">Menunggu</span>
                        @elseif($l->status == 'dikonfirmasi')
                            <span class="status-oke">Dikonfirmasi</span>
                        @else
                            <span class="status-tolak">Ditolak</span>
                        @endif
                    </td>

                    <td style="display:flex;gap:8px;flex-wrap:wrap;">

                        <a href="/admin/lansia/{{ $l->id }}" class="btn btn-blue">Detail</a>
                        <a href="/admin/lansia/{{ $l->id }}/edit" class="btn btn-green">Edit</a>

                        <form action="/admin/lansia/{{ $l->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-red" onclick="return confirm('Hapus data?')">
                                Hapus
                            </button>
                        </form>

                        @if($l->status == 'menunggu')

                        <form action="/admin/lansia/{{ $l->id }}/verifikasi" method="POST">
                            @csrf
                            <button class="btn btn-green">✔ Terima</button>
                        </form>

                        <form action="/admin/lansia/{{ $l->id }}/tolak" method="POST">
                            @csrf
                            <button class="btn btn-red">✖ Tolak</button>
                        </form>

                        @endif

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;">Tidak ada data</td>
                </tr>
                @endforelse

                </tbody>

            </table>

        </div>

    </div>
</x-app-layout>