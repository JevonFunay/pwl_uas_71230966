<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ auth()->user()->peran === 'admin' ? 'Edit Transaksi Peminjaman' : 'Ubah Status Peminjaman' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if(auth()->user()->peran === 'admin')
                            <p style="margin-bottom: 10px;">
                                <label>Peminjam:</label><br>
                                <select name="user_id" style="border: 1px solid #999; padding: 4px 6px; width: 320px;" required>
                                    @foreach($anggotaList as $anggota)
                                        <option value="{{ $anggota->id }}" {{ old('user_id', $peminjaman->user_id) == $anggota->id ? 'selected' : '' }}>
                                            {{ $anggota->name }} ({{ $anggota->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id') <br><small>{{ $message }}</small> @enderror
                            </p>

                            <p style="margin-bottom: 10px;">
                                <label>Peralatan:</label><br>
                                <select name="peralatan_id" style="border: 1px solid #999; padding: 4px 6px; width: 360px;" required>
                                    @foreach($peralatanList as $alat)
                                        <option value="{{ $alat->id }}" {{ old('peralatan_id', $peminjaman->peralatan_id) == $alat->id ? 'selected' : '' }}>
                                            {{ $alat->kode_alat }} - {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('peralatan_id') <br><small>{{ $message }}</small> @enderror
                            </p>

                            <p style="margin-bottom: 10px;">
                                <label>Jumlah:</label><br>
                                <input type="number" name="jumlah" min="1" value="{{ old('jumlah', $peminjaman->jumlah) }}" style="border: 1px solid #999; padding: 4px 6px; width: 150px;" required>
                                @error('jumlah') <br><b>{{ $message }}</b> @enderror
                            </p>

                            <p style="margin-bottom: 10px;">
                                <label>Status:</label><br>
                                <select name="status" style="border: 1px solid #999; padding: 4px 6px; width: 180px;" required>
                                    <option value="dipinjam" {{ old('status', $peminjaman->status) === 'dipinjam' ? 'selected' : '' }}>dipinjam</option>
                                    <option value="dikembalikan" {{ old('status', $peminjaman->status) === 'dikembalikan' ? 'selected' : '' }}>dikembalikan</option>
                                </select>
                                @error('status') <br><small>{{ $message }}</small> @enderror
                            </p>

                            <p style="margin-bottom: 10px;">
                                <label>Tanggal Pinjam:</label><br>
                                <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam ? $peminjaman->tanggal_pinjam->format('Y-m-d') : '') }}" style="border: 1px solid #999; padding: 4px 6px;" required>
                                @error('tanggal_pinjam') <br><small>{{ $message }}</small> @enderror
                            </p>

                            <p style="margin-bottom: 14px;">
                                <label>Tanggal Kembali (opsional):</label><br>
                                <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('Y-m-d') : '') }}" style="border: 1px solid #999; padding: 4px 6px;">
                                @error('tanggal_kembali') <br><small>{{ $message }}</small> @enderror
                            </p>
                        @else
                            <p style="margin-bottom: 12px;">
                                Peminjam: {{ $peminjaman->user->name ?? '-' }}<br>
                                Peralatan: {{ $peminjaman->peralatan->kode_alat ?? '-' }} - {{ $peminjaman->peralatan->nama_alat ?? '-' }}<br>
                                Jumlah: {{ $peminjaman->jumlah }}<br>
                                Tanggal Pinjam: {{ $peminjaman->tanggal_pinjam ? $peminjaman->tanggal_pinjam->format('Y-m-d') : '-' }}
                            </p>

                            <p style="margin-bottom: 10px;">
                                <label>Status:</label><br>
                                <select name="status" style="border: 1px solid #999; padding: 4px 6px; width: 180px;" required>
                                    <option value="dipinjam" {{ old('status', $peminjaman->status) === 'dipinjam' ? 'selected' : '' }}>dipinjam</option>
                                    <option value="dikembalikan" {{ old('status', $peminjaman->status) === 'dikembalikan' ? 'selected' : '' }}>dikembalikan</option>
                                </select>
                                @error('status') <br><b>{{ $message }}</b> @enderror
                            </p>

                            <p style="margin-bottom: 14px;">
                                <label>Tanggal Kembali (opsional):</label><br>
                                <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('Y-m-d') : now()->toDateString()) }}" style="border: 1px solid #999; padding: 4px 6px;">
                                @error('tanggal_kembali') <br><small>{{ $message }}</small> @enderror
                            </p>
                        @endif

                        <button type="submit" style="padding: 5px 12px; border: 1px solid #666; background: #eee;">Update</button>
                        <a href="{{ route('peminjaman.index') }}" style="margin-left: 8px; text-decoration: underline;">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
