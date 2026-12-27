<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dokter</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1f2937; }
        h1 { margin-bottom: 16px; text-align: center; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #9ca3af; padding: 6px; text-align: left; }
        th { background: #e5e7eb; }
    </style>
</head>
<body>
    <h1>Data Dokter</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Poli</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dokters as $dokter)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $dokter->nama }}</td>
                    <td>{{ $dokter->email }}</td>
                    <td>{{ $dokter->no_ktp ?? '-' }}</td>
                    <td>{{ $dokter->no_hp ?? '-' }}</td>
                    <td>{{ $dokter->alamat ?? '-' }}</td>
                    <td>{{ $dokter->poli->nama_poli ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
