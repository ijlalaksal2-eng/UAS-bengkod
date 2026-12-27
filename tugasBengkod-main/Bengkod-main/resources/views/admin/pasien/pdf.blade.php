<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1f2937; }
        h1 { margin-bottom: 16px; text-align: center; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #9ca3af; padding: 6px; text-align: left; }
        th { background: #e5e7eb; }
    </style>
</head>
<body>
    <h1>Data Pasien</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. RM</th>
                <th>Nama Pasien</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pasiens as $pasien)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $pasien->no_rm ?? '-' }}</td>
                    <td>{{ $pasien->nama }}</td>
                    <td>{{ $pasien->email }}</td>
                    <td>{{ $pasien->no_ktp ?? '-' }}</td>
                    <td>{{ $pasien->no_hp ?? '-' }}</td>
                    <td>{{ $pasien->alamat ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
