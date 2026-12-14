<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');

        $data = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->when($user->peran === 'anggota', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->orderByDesc('tanggal_pinjam')
            ->orderByDesc('id')
            ->get();

        return view('peminjaman.index', compact('data', 'statusFilter'));
    }

    public function create()
    {
        $user = auth()->user();
        $anggotaList = $user->peran === 'admin'
            ? User::where('peran', 'anggota')->orderBy('name')->get()
            : collect();
        $peralatanList = Peralatan::orderBy('nama_alat')->get();

        return view('peminjaman.create', compact('anggotaList', 'peralatanList'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->peran === 'admin') {
            $validated = $request->validate([
                'user_id' => ['required', 'exists:users,id'],
                'peralatan_id' => ['required', 'exists:peralatan,id'],
                'jumlah' => ['required', 'integer', 'min:1'],
                'tanggal_pinjam' => ['required', 'date'],
                'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
                'status' => ['required', 'in:dipinjam,dikembalikan'],
            ]);
        } else {
            $validated = $request->validate([
                'peralatan_id' => ['required', 'exists:peralatan,id'],
                'jumlah' => ['required', 'integer', 'min:1'],
                'tanggal_pinjam' => ['required', 'date'],
            ]);

            $validated['user_id'] = $user->id;
            $validated['tanggal_kembali'] = null;
            $validated['status'] = 'dipinjam';
        }

        $peralatan = Peralatan::findOrFail($validated['peralatan_id']);

        if ($validated['status'] === 'dipinjam' && $peralatan->stok < $validated['jumlah']) {
            return back()
                ->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia untuk '.$peralatan->nama_alat.' hanya '.$peralatan->stok.' unit.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $peralatan) {
            if ($validated['status'] === 'dipinjam') {
                $peralatan->decrement('stok', $validated['jumlah']);
                $validated['tanggal_kembali'] = null;
            } elseif (empty($validated['tanggal_kembali'])) {
                $validated['tanggal_kembali'] = now()->toDateString();
            }

            TransaksiPeminjaman::create($validated);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil ditambahkan dan stok peralatan diperbarui.');
    }

    public function edit(TransaksiPeminjaman $peminjaman)
    {
        $user = auth()->user();

        if ($user->peran === 'anggota' && $peminjaman->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengubah transaksi peminjaman ini.');
        }

        $peminjaman->load(['user', 'peralatan']);

        $anggotaList = $user->peran === 'admin'
            ? User::where('peran', 'anggota')->orderBy('name')->get()
            : collect();
        $peralatanList = Peralatan::orderBy('nama_alat')->get();

        return view('peminjaman.edit', compact('peminjaman', 'anggotaList', 'peralatanList'));
    }

    public function update(Request $request, TransaksiPeminjaman $peminjaman)
    {
        $user = auth()->user();

        if ($user->peran === 'anggota') {
            if ($peminjaman->user_id !== $user->id) {
                abort(403, 'Anda tidak berhak mengubah transaksi peminjaman ini.');
            }

            $validated = $request->validate([
                'status' => ['required', 'in:dipinjam,dikembalikan'],
                'tanggal_kembali' => [
                    'nullable',
                    'date',
                    'after_or_equal:'.$peminjaman->tanggal_pinjam->format('Y-m-d'),
                ],
            ]);

            $peralatan = Peralatan::findOrFail($peminjaman->peralatan_id);
            $oldStatus = $peminjaman->status;
            $newStatus = $validated['status'];

            if ($oldStatus === 'dikembalikan' && $newStatus === 'dipinjam' && $peralatan->stok < $peminjaman->jumlah) {
                return back()
                    ->withErrors(['status' => 'Stok '.$peralatan->nama_alat.' tidak mencukupi (tersedia: '.$peralatan->stok.' unit).'])
                    ->withInput();
            }

            DB::transaction(function () use ($peminjaman, $peralatan, $oldStatus, $newStatus, $validated) {
                if ($oldStatus === 'dipinjam' && $newStatus === 'dikembalikan') {
                    $peralatan->increment('stok', $peminjaman->jumlah);
                    $tanggalKembali = $validated['tanggal_kembali'] ?: now()->toDateString();
                } elseif ($oldStatus === 'dikembalikan' && $newStatus === 'dipinjam') {
                    $peralatan->decrement('stok', $peminjaman->jumlah);
                    $tanggalKembali = null;
                } else {
                    $tanggalKembali = $newStatus === 'dikembalikan'
                        ? ($validated['tanggal_kembali'] ?: ($peminjaman->tanggal_kembali?->format('Y-m-d') ?? now()->toDateString()))
                        : null;
                }

                $peminjaman->update([
                    'status' => $newStatus,
                    'tanggal_kembali' => $tanggalKembali,
                ]);
            });

            return redirect()->route('peminjaman.index')
                ->with('success', 'Status peminjaman berhasil diperbarui dan stok peralatan tersinkronisasi.');
        }

        // Admin boleh mengubah seluruh kolom transaksi dengan integritas stok otomatis
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'peralatan_id' => ['required', 'exists:peralatan,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'status' => ['required', 'in:dipinjam,dikembalikan'],
        ]);

        $newPeralatan = Peralatan::findOrFail($validated['peralatan_id']);
        $stokTersedia = $newPeralatan->stok;
        if ($peminjaman->status === 'dipinjam' && (int) $peminjaman->peralatan_id === (int) $validated['peralatan_id']) {
            $stokTersedia += $peminjaman->jumlah;
        }

        if ($validated['status'] === 'dipinjam' && $stokTersedia < $validated['jumlah']) {
            return back()
                ->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia untuk '.$newPeralatan->nama_alat.' hanya '.$stokTersedia.' unit.'])
                ->withInput();
        }

        DB::transaction(function () use ($peminjaman, $validated) {
            if ($peminjaman->status === 'dipinjam') {
                Peralatan::where('id', $peminjaman->peralatan_id)->increment('stok', $peminjaman->jumlah);
            }

            if ($validated['status'] === 'dipinjam') {
                Peralatan::where('id', $validated['peralatan_id'])->decrement('stok', $validated['jumlah']);
                $validated['tanggal_kembali'] = null;
            } elseif (empty($validated['tanggal_kembali'])) {
                $validated['tanggal_kembali'] = now()->toDateString();
            }

            $peminjaman->update($validated);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil diperbarui dan stok peralatan tersinkronisasi.');
    }

    public function destroy(TransaksiPeminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->status === 'dipinjam') {
                Peralatan::where('id', $peminjaman->peralatan_id)->increment('stok', $peminjaman->jumlah);
            }

            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus dan stok peralatan disesuaikan.');
    }

    public function pdf(Request $request)
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');

        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->when($user->peran === 'anggota', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->orderByDesc('tanggal_pinjam')
            ->orderByDesc('id')
            ->get();

        $pdf = Pdf::loadView('peminjaman.pdf', compact('transaksi', 'user', 'statusFilter'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Peminjaman_Lab_'.now()->format('Ymd_His').'.pdf');
    }
}
