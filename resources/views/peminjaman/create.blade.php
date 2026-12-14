<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Transaksi Peminjaman
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf

                        @if(auth()->user()->peran === 'admin')
                            <p style="margin-bottom: 10px;">
                                <label>Peminjam:</label><br>
                                <select name="user_id" style="border: 1px solid #999; padding: 4px 6px; width: 320px;" required>
                                    <option value="">-- Pilih Anggota --</option>
                                    @foreach($anggotaList as $anggota)
                                        <option value="{{ $anggota->id }}" {{ old('user_id') == $anggota->id ? 'selected' : '' }}>
                                            {{ $anggota->name }} ({{ $anggota->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id') <br><small>{{ $message }}</small> @enderror
                            </p>
                        @else
                            <p style="margin-bottom: 10px;">Peminjam: <b>{{ auth()->user()->name }}</b> ({{ auth()->user()->email }})</p>
                        @endif

                        <p style="margin-bottom: 10px;">
                            <label>Peralatan:</label><br>
                            <select name="peralatan_id" style="border: 1px solid #999; padding: 4px 6px; width: 360px;" required>
                                <option value="">-- Pilih Peralatan --</option>
                                @foreach($peralatanList as $alat)
                                    <option value="{{ $alat->id }}" {{ old('peralatan_id') == $alat->id ? 'selected' : '' }}>
                                        {{ $alat->kode_alat }} - {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('peralatan_id') <br><small>{{ $message }}</small> @enderror
                        </p>

                        <p style="margin-bottom: 10px;">
                            <label>Jumlah:</label><br>
                            <input type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" style="border: 1px solid #999; padding: 4px 6px; width: 150px;" required>
                            @error('jumlah') <br><b>{{ $message }}</b> @enderror
                        </p>

                        <p style="margin-bottom: 10px;">
                            <label>Tanggal Pinjam:</label><br>
                            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" style="border: 1px solid #999; padding: 4px 6px;" required>
                            @error('tanggal_pinjam') <br><small>{{ $message }}</small> @enderror
                        </p>

                        @if(auth()->user()->peran === 'admin')
                            <p style="margin-bottom: 10px;">
                                <label>Status:</label><br>
                                <select name="status" style="border: 1px solid #999; padding: 4px 6px; width: 180px;" required>
                                    <option value="dipinjam" {{ old('status', 'dipinjam') === 'dipinjam' ? 'selected' : '' }}>dipinjam</option>
                                    <option value="dikembalikan" {{ old('status') === 'dikembalikan' ? 'selected' : '' }}>dikembalikan</option>
                                </select>
                                @error('status') <br><small>{{ $message }}</small> @enderror
                            </p>

                            <p style="margin-bottom: 14px;">
                                <label>Tanggal Kembali (opsional):</label><br>
                                <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" style="border: 1px solid #999; padding: 4px 6px;">
                                @error('tanggal_kembali') <br><small>{{ $message }}</small> @enderror
                            </p>
                        @endif

                        <button type="submit" style="padding: 5px 12px; border: 1px solid #666; background: #eee;">Simpan</button>
                        <a href="{{ route('peminjaman.index') }}" style="margin-left: 8px; text-decoration: underline;">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
