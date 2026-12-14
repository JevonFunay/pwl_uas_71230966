<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Peralatan Laboratorium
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
                        @if(auth()->user()->peran === 'admin')
                            <a href="{{ route('peralatan.create') }}" style="padding: 5px 10px; border: 1px solid #666; background: #eee; text-decoration: none;">+ Tambah Peralatan</a>
                        @else
                            <a href="{{ route('peminjaman.create') }}" style="padding: 5px 10px; border: 1px solid #666; background: #eee; text-decoration: none;">+ Pinjam Peralatan</a>
                        @endif
                    </div>

                    <form method="GET" action="{{ route('peralatan.index') }}" style="margin-bottom: 14px;">
                        <input type="text" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Cari kode / nama / kategori" style="border: 1px solid #999; padding: 4px 6px;">
                        <select name="kondisi" style="border: 1px solid #999; padding: 4px 6px;">
                            <option value="">-- Semua Kondisi --</option>
                            <option value="baik" {{ $kondisiFilter === 'baik' ? 'selected' : '' }}>baik</option>
                            <option value="rusak_ringan" {{ $kondisiFilter === 'rusak_ringan' ? 'selected' : '' }}>rusak_ringan</option>
                        </select>
                        <button type="submit" style="padding: 4px 10px; border: 1px solid #666; background: #eee;">Cari</button>
                        <a href="{{ route('peralatan.index') }}" style="margin-left: 6px; text-decoration: underline;">Reset</a>
                    </form>

                    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                        <thead>
                            <tr style="background: #f2f2f2;">
                                <th style="border: 1px solid #999; padding: 6px;">No</th>
                                <th style="border: 1px solid #999; padding: 6px; text-align: left;">Kode Alat</th>
                                <th style="border: 1px solid #999; padding: 6px; text-align: left;">Nama Alat</th>
                                <th style="border: 1px solid #999; padding: 6px; text-align: left;">Kategori</th>
                                <th style="border: 1px solid #999; padding: 6px;">Stok</th>
                                <th style="border: 1px solid #999; padding: 6px;">Kondisi</th>
                                @if(auth()->user()->peran === 'admin')
                                    <th style="border: 1px solid #999; padding: 6px;">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $alat)
                                <tr>
                                    <td style="border: 1px solid #999; padding: 6px; text-align: center;">{{ $loop->iteration }}</td>
                                    <td style="border: 1px solid #999; padding: 6px;">{{ $alat->kode_alat }}</td>
                                    <td style="border: 1px solid #999; padding: 6px;">{{ $alat->nama_alat }}</td>
                                    <td style="border: 1px solid #999; padding: 6px;">{{ $alat->kategori }}</td>
                                    <td style="border: 1px solid #999; padding: 6px; text-align: center;">{{ $alat->stok }}</td>
                                    <td style="border: 1px solid #999; padding: 6px; text-align: center;">{{ $alat->kondisi }}</td>
                                    @if(auth()->user()->peran === 'admin')
                                        <td style="border: 1px solid #999; padding: 6px; text-align: center;">
                                            <a href="{{ route('peralatan.edit', $alat->id) }}" style="text-decoration: underline;">Edit</a> |
                                            <form action="{{ route('peralatan.destroy', $alat->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus peralatan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="text-decoration: underline;">Hapus</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->peran === 'admin' ? 7 : 6 }}" style="border: 1px solid #999; padding: 8px; text-align: center;">
                                        Belum ada data peralatan.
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
