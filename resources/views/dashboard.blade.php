<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>Selamat datang, <b>{{ auth()->user()->name }}</b> ({{ auth()->user()->peran }}).</p>
                    <br>
                    <p>Ringkasan data:</p>
                    <ul style="list-style: disc; margin-left: 20px; margin-top: 6px; margin-bottom: 14px;">
                        <li>Jumlah Jenis Peralatan: {{ $totalPeralatan }}</li>
                        <li>Total Stok Tersedia: {{ $totalStok }}</li>
                        <li>Transaksi Dipinjam: {{ $sedangDipinjam }}</li>
                        <li>Transaksi Dikembalikan: {{ $sudahDikembalikan }}</li>
                    </ul>
                    <p>
                        <a href="{{ route('peralatan.index') }}" style="text-decoration: underline;">Data Peralatan</a> |
                        <a href="{{ route('peminjaman.index') }}" style="text-decoration: underline;">Transaksi Peminjaman</a> |
                        <a href="{{ route('peminjaman.pdf') }}" target="_blank" style="text-decoration: underline;">Cetak Laporan PDF</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
