<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    public function index(Request $request)
    {
        $kondisiFilter = $request->query('kondisi');
        $keyword = $request->query('keyword');

        $data = Peralatan::query()
            ->when($kondisiFilter, function ($query) use ($kondisiFilter) {
                $query->where('kondisi', $kondisiFilter);
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('kode_alat', 'like', '%'.$keyword.'%')
                        ->orWhere('nama_alat', 'like', '%'.$keyword.'%')
                        ->orWhere('kategori', 'like', '%'.$keyword.'%');
                });
            })
            ->orderBy('kode_alat', 'asc')
            ->get();

        return view('peralatan.index', compact('data', 'kondisiFilter', 'keyword'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_alat' => ['required', 'string', 'max:30', 'unique:peralatan,kode_alat'],
            'nama_alat' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:80'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'in:baik,rusak_ringan'],
        ]);

        Peralatan::create($validated);

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil ditambahkan.');
    }

    public function edit(Peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, Peralatan $peralatan)
    {
        $validated = $request->validate([
            'kode_alat' => ['required', 'string', 'max:30', 'unique:peralatan,kode_alat,'.$peralatan->id],
            'nama_alat' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:80'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'in:baik,rusak_ringan'],
        ]);

        $peralatan->update($validated);

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil diperbarui.');
    }

    public function destroy(Peralatan $peralatan)
    {
        if ($peralatan->transaksiPeminjaman()->exists()) {
            return redirect()->route('peralatan.index')
                ->with('error', 'Peralatan tidak dapat dihapus karena masih memiliki riwayat transaksi peminjaman.');
        }

        $peralatan->delete();

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil dihapus.');
    }
}
