<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid p-4">

    <h4>Data Dokter</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white">
            <thead class="table-success">
                <tr>
                    <th>ID</th><th>Nama Dokter</th><th>NIK</th><th>SSO User ID</th>
                    <th>Spesialisasi</th><th>Poli</th><th>No. STR</th><th>No. SIP</th>
                    <th>Berlaku SIP</th><th>No. WA</th><th>Status</th><th>Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dokter as $d)
                    <tr>
                        <td>{{ $d->id_dokter }}</td>
                        <td>{{ $d->nama_lengkap_gelar }}</td>
                        <td>************{{ substr($d->nik, -4) }}</td>
                        <td>{{ $d->sso_user_id }}</td>
                        <td>{{ $d->spesialisasi }}</td>
                        <td>{{ $d->poli->nama_poli ?? '-' }}</td>
                        <td>{{ $d->no_str }}</td>
                        <td>{{ $d->no_sip }}</td>
                        <td>{{ $d->tgl_expired_sip->format('d-m-Y') }}</td>
                        <td>{{ $d->no_wa }}</td>
                        <td>{{ $d->status_aktif }}</td>
                        <td>{{ $d->admin->nama_admin }}</td>
                    </tr>
                @empty
                    <tr><td colspan="12" class="text-center">Belum ada data dokter</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h4 class="mt-4">Admin Klinik</h4>
    <table class="table table-bordered bg-white">
        <thead class="table-success">
            <tr><th>ID</th><th>SSO User ID</th><th>Nama Admin</th></tr>
        </thead>
        <tbody>
            @forelse ($admin as $a)
                <tr><td>{{ $a->id_admin }}</td><td>{{ $a->sso_user_id }}</td><td>{{ $a->nama_admin }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center">Belum ada data admin</td></tr>
            @endforelse
        </tbody>
    </table>

    <h4 class="mt-4">Poli</h4>
    <table class="table table-bordered bg-white">
        <thead class="table-success">
            <tr><th>ID</th><th>Nama Poli</th></tr>
        </thead>
        <tbody>
            @forelse ($poli as $p)
                <tr><td>{{ $p->id_poli }}</td><td>{{ $p->nama_poli }}</td></tr>
            @empty
                <tr><td colspan="2" class="text-center">Belum ada data poli</td></tr>
            @endforelse
        </tbody>
    </table>

    <h4 class="mt-4">Sesi Jadwal</h4>
    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead class="table-success">
                <tr>
                    <th>ID</th><th>Dokter</th><th>Tanggal</th><th>Shift</th>
                    <th>Jam Mulai</th><th>Jam Selesai</th><th>Status Override</th><th>Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jadwal as $j)
                    <tr>
                        <td>{{ $j->id_sesi }}</td>
                        <td>{{ $j->dokter->nama_lengkap_gelar }}</td>
                        <td>{{ $j->tanggal_praktik->format('d-m-Y') }}</td>
                        <td>{{ $j->shift }}</td>
                        <td>{{ substr($j->jam_mulai, 0, 5) }}</td>
                        <td>{{ substr($j->jam_selesai, 0, 5) }}</td>
                        <td>{{ $j->status_override }}</td>
                        <td>{{ $j->admin->nama_admin }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center">Belum ada jadwal</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</body>
</html>