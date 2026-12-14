<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
</head>
<body>
    <h3>Laporan Peminjaman Peralatan Laboratorium</h3>
    <p>
        Dicetak oleh: {{ $user->name }} ({{ $user->peran }})<br>
        Waktu cetak: {{ now()->format('d-m-Y H:i') }} WIB<br>
        Filter status: {{ $statusFilter ? $statusFilter : 'semua' }}
    </p>

    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Kode Alat</th>
                <th>Nama Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->peralatan->kode_alat ?? '-' }}</td>
                    <td>{{ $item->peralatan->nama_alat ?? '-' }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->tanggal_pinjam ? $item->tanggal_pinjam->format('Y-m-d') : '-' }}</td>
                    <td>{{ $item->tanggal_kembali ? $item->tanggal_kembali->format('Y-m-d') : '-' }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Total transaksi: {{ $transaksi->count() }} | Total jumlah: {{ $transaksi->sum('jumlah') }}</p>
</body>
</html>
