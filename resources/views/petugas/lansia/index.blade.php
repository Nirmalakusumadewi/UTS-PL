<h2 style="margin-bottom:15px;">Data Lansia (Petugas)</h2>

<!-- STATISTIK CARDS -->
<div style="
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap:12px;
    margin-bottom:20px;
">

    <div style="background:linear-gradient(135deg,#3b82f6,#60a5fa);color:white;padding:15px;border-radius:12px;">
        <div style="font-size:14px;">Total Data</div>
        <div style="font-size:26px;font-weight:bold;">
            {{ $lansia->count() }}
        </div>
    </div>

    <div style="background:linear-gradient(135deg,#facc15,#fde047);padding:15px;border-radius:12px;">
        <div style="font-size:14px;">Menunggu</div>
        <div style="font-size:26px;font-weight:bold;">
            {{ $lansia->where('status','menunggu')->count() }}
        </div>
    </div>

    <div style="background:linear-gradient(135deg,#22c55e,#86efac);padding:15px;border-radius:12px;">
        <div style="font-size:14px;">Dikonfirmasi</div>
        <div style="font-size:26px;font-weight:bold;">
            {{ $lansia->where('status','dikonfirmasi')->count() }}
        </div>
    </div>

    <div style="background:linear-gradient(135deg,#ef4444,#fca5a5);padding:15px;border-radius:12px;">
        <div style="font-size:14px;">Ditolak</div>
        <div style="font-size:26px;font-weight:bold;">
            {{ $lansia->where('status','ditolak')->count() }}
        </div>
    </div>

    <div style="background:linear-gradient(135deg,#a855f7,#d8b4fe);padding:15px;border-radius:12px;">
        <div style="font-size:14px;">Meninggal</div>
        <div style="font-size:26px;font-weight:bold;">
            {{ $lansia->where('status','meninggal')->count() }}
        </div>
    </div>

</div>

<!-- TABLE -->
<div style="background:white;border-radius:12px;overflow:hidden;box-shadow:0 5px 15px rgba(0,0,0,0.1);">

    <table width="100%" cellpadding="12" cellspacing="0" style="border-collapse:collapse;">

        <tr style="background:#111827;color:white;">
            <th align="left">Nama</th>
            <th align="left">Umur</th>
            <th align="left">Status</th>
        </tr>

        @foreach($lansia as $l)
        <tr style="border-bottom:1px solid #eee;">
            <td>{{ $l->nama }}</td>
            <td>{{ $l->umur }}</td>
            <td>
                <span style="
                    padding:4px 10px;
                    border-radius:20px;
                    font-size:12px;
                    color:white;
                    background:
                        {{ $l->status == 'dikonfirmasi' ? '#22c55e' : '' }}
                        {{ $l->status == 'menunggu' ? '#facc15' : '' }}
                        {{ $l->status == 'ditolak' ? '#ef4444' : '' }}
                        {{ $l->status == 'meninggal' ? '#a855f7' : '' }};
                ">
                    {{ $l->status }}
                </span>
            </td>
        </tr>
        @endforeach

    </table>

</div>