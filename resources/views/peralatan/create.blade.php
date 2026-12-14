<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Peralatan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('peralatan.store') }}" method="POST">
                        @csrf

                        <p style="margin-bottom: 10px;">
                            <label>Kode Alat:</label><br>
                            <input type="text" name="kode_alat" value="{{ old('kode_alat') }}" style="border: 1px solid #999; padding: 4px 6px; width: 320px;" required>
                            @error('kode_alat') <br><small>{{ $message }}</small> @enderror
                        </p>

                        <p style="margin-bottom: 10px;">
                            <label>Nama Alat:</label><br>
                            <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" style="border: 1px solid #999; padding: 4px 6px; width: 320px;" required>
                            @error('nama_alat') <br><small>{{ $message }}</small> @enderror
                        </p>

                        <p style="margin-bottom: 10px;">
                            <label>Kategori:</label><br>
                            <input type="text" name="kategori" value="{{ old('kategori') }}" style="border: 1px solid #999; padding: 4px 6px; width: 320px;" required>
                            @error('kategori') <br><small>{{ $message }}</small> @enderror
                        </p>

                        <p style="margin-bottom: 10px;">
                            <label>Stok:</label><br>
                            <input type="number" name="stok" min="0" value="{{ old('stok', 1) }}" style="border: 1px solid #999; padding: 4px 6px; width: 150px;" required>
                            @error('stok') <br><small>{{ $message }}</small> @enderror
                        </p>

                        <p style="margin-bottom: 14px;">
                            <label>Kondisi:</label><br>
                            <select name="kondisi" style="border: 1px solid #999; padding: 4px 6px; width: 180px;" required>
                                <option value="baik" {{ old('kondisi', 'baik') === 'baik' ? 'selected' : '' }}>baik</option>
                                <option value="rusak_ringan" {{ old('kondisi') === 'rusak_ringan' ? 'selected' : '' }}>rusak_ringan</option>
                            </select>
                            @error('kondisi') <br><small>{{ $message }}</small> @enderror
                        </p>

                        <button type="submit" style="padding: 5px 12px; border: 1px solid #666; background: #eee;">Simpan</button>
                        <a href="{{ route('peralatan.index') }}" style="margin-left: 8px; text-decoration: underline;">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
