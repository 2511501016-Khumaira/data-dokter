<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Dokter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3 class="mb-3">Data Dokter Klinik UNISA</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white">
            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Nama Dokter</th>
                    <th>Poli</th>
                    <th>Spesialisasi</th>
                    <th>Berlaku SIP</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dokter as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $d->nama_lengkap_gelar }}</td>
                        <td>{{ $d->poli->nama_poli ?? '-' }}</td>
                        <td>{{ $d->spesialisasi }}</td>
                        <td>{{ $d->tgl_expired_sip->format('d-m-Y') }}</td>
                        <td>{{ $d->status_aktif }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada data dokter</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>