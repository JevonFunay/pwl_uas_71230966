<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ auth()->user()->peran === 'admin' ? 'Daftar Transaksi Peminjaman' : 'Peminjaman Saya' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <p style="margin-bottom: 12px; padding: 8px; border: 1px solid #666;">{{ session('success') }}</p>
                    @endif

                    @if(session('error'))
                        <p style="margin-bottom: 12px; padding: 8px; border: 1px solid #000;">Error: {{ session('error') }}</p>
                    @endif

                    <div style="margin-bottom: 12px;">
                        <a href="{{ route('peminjaman.create') }}" style="padding: 5px 10px; border: 1px solid #666; background: #eee; text-decoration: none;">+ Tambah Peminjaman</a>
                        <a href="{{ route('peminjaman.pdf', ['status' => $statusFilter]) }}" target="_blank" style="margin-left: 6px; padding: 5px 10px; border: 1px solid #666; background: #eee; text-decoration: none;">Cetak Laporan PDF</a>
                    </div>

                    <form method="GET" action="{{ route('peminjaman.index') }}" style="margin-bottom: 14px;">
                        <select name="status" style="border: 1px solid #999; padding: 4px 6px;">
                            <option value="">-- Semua Status --</option>
                            <option value="dipinjam" {{ $statusFilter === 'dipinjam' ? 'selected' : '' }}>dipinjam</option>
                            <option value="dikembalikan" {{ $statusFilter === 'dikembalikan' ? 'selected' : '' }}>dikembalikan</option>
                        </select>
                        <button type="submit" style="padding: 4px 10px; border: 1px solid #666; background: #eee;">Filter</button>
                        <a href="{{ route('peminjaman.index') }}" style="margin-left: 6px; text-decoration: underline;">Reset</a>
                    </form>

                    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                        <thead>
                            <tr style="background: #f2f2f2;">
                                <th style="border: 1px solid #999; padding: 6px;">No</th>
                                <th style="border: 1px solid #999; padding: 6px; text-align: left;">Peminjam</th>
                                <th style="border: 1px solid #999; padding: 6px; text-align: left;">Peralatan</th>
                                <th style="border: 1px solid #999; padding: 6px;">Jumlah</th>
                                <th style="border: 1px solid #999; padding: 6px;">Tanggal Pinjam</th>
                                <th style="border: 1px solid #999; padding: 6px;">Tanggal Kembali</th>
                                <th style="border: 1px solid #999; padding: 6px;">Status</th>
                                <th style="border: 1px solid #999; padding: 6px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    <td style="border: 1px solid #999; padding: 6px; text-align: center;">{{ $loop->iteration }}</td>
                                    <td style="border: 1px solid #999; padding: 6px;">{{ $item->user->name ?? '-' }}</td>
                                    <td style="border: 1px solid #999; padding: 6px;">{{ $item->peralatan->kode_alat ?? '-' }} - {{ $item->peralatan->nama_alat ?? '-' }}</td>
                                    <td style="border: 1px solid #999; padding: 6px; text-align: center;">{{ $item->jumlah }}</td>
                                    <td style="border: 1px solid #999; padding: 6px; text-align: center;">{{ $item->tanggal_pinjam ? $item->tanggal_pinjam->format('Y-m-d') : '-' }}</td>
                                    <td style="border: 1px solid #999; padding: 6px; text-align: center;">{{ $item->tanggal_kembali ? $item->tanggal_kembali->format('Y-m-d') : '-' }}</td>
                                    <td style="border: 1px solid #999; padding: 6px; text-align: center;">{{ $item->status }}</td>
                                    <td style="border: 1px solid #999; padding: 6px; text-align: center;">
                                        <a href="{{ route('peminjaman.edit', $item->id) }}" style="text-decoration: underline;">
                                            {{ auth()->user()->peran === 'admin' ? 'Edit' : 'Ubah Status' }}
                                        </a>
                                        @if(auth()->user()->peran === 'admin')
                                            |
                                            <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="text-decoration: underline;">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="border: 1px solid #999; padding: 8px; text-align: center;">
                                        Belum ada data transaksi peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
