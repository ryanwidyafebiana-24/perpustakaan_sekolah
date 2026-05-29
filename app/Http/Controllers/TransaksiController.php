<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // ============ YANG UDAH ADA (UNTUK ADMIN) ============
    public function index()
    {
        $transaksi = Transaksi::with('anggota', 'buku')->get();
        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $anggota = Anggota::all();
        $buku = Buku::all();
        return view('transaksi.create', compact('anggota', 'buku'));
    }

    public function store(Request $request)
    {
        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok <= 0) {
            return redirect('/transaksi')->with('error', 'Stok buku habis');
        }

        $kode = 'PJM-' . date('Ymd') . '-' . rand(1000, 9999);

        Transaksi::create([
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'tanggal_jatuh_tempo' => now()->addDays(7),
            'kode_peminjaman' => $kode,
            'status' => $request->status
        ]);

        $buku->stok -= $request->jumlah_pinjam;
        $buku->save();

        return redirect('/transaksi')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $anggota = Anggota::all();
        $buku = Buku::all();
        return view('transaksi.edit', compact('transaksi', 'anggota', 'buku'));
    }

    public function update(Request $request, string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $buku = Buku::findOrFail($request->buku_id);

        if ($transaksi->status == 'dipinjam' && $request->status == 'dikembalikan') {
            $buku->stok += $transaksi->jumlah_pinjam;
            $buku->save();
        }

        $transaksi->update([
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status
        ]);

        return redirect('/transaksi')->with('success', 'Transaksi berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();
        return redirect('/transaksi')->with('success', 'Transaksi berhasil dihapus');
    }


    // Halaman peminjaman (khusus user)
    public function peminjaman()
    {
        $peminjaman = Transaksi::with('anggota', 'buku')->get();

        return view('transaksi.peminjaman', compact('peminjaman'));
    }

    // Proses pinjam buku (user)
    public function pinjam(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
            'anggota_id' => 'required',
            'jumlah_pinjam' => 'required|integer|min:1'
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        // Cek stok
        if ($buku->stok < $request->jumlah_pinjam) {
            return back()->with('error', 'Stok buku tidak mencukupi!');
        }

        // Generate kode peminjaman
        $kode = 'PJM-' . date('Ymd') . '-' . rand(1000, 9999);

        // Simpan transaksi
        $transaksi = Transaksi::create([
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
            'kode_peminjaman' => $kode,
            'tanggal_jatuh_tempo' => now()->addDays(7)
        ]);

        // Kurangi stok
        $buku->stok -= $request->jumlah_pinjam;
        $buku->save();

        return redirect()->route('pengembalian')->with('success', "Buku dipinjam! Kode: {$kode}");
    }

    // Halaman pengembalian (user)
    public function pengembalian()
    {
        return view('transaksi.pengembalian');
    }

    // Cari transaksi berdasarkan kode
    public function cari(Request $request)
    {
        $request->validate([
            'kode' => 'required'
        ]);

        $transaksi = Transaksi::where('kode_peminjaman', $request->kode)
            ->where('status', 'dipinjam')
            ->with('buku', 'anggota')
            ->first();

        if (!$transaksi) {
            return back()->with('error', 'Kode tidak ditemukan atau buku sudah dikembalikan!');
        }

        return view('transaksi.hasil', compact('transaksi'));
    }

    // Proses kembalikan buku (user)
    public function kembalikan($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->status == 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan!');
        }

        // Tambah stok
        $buku = Buku::findOrFail($transaksi->buku_id);
        $buku->stok += $transaksi->jumlah_pinjam;
        $buku->save();

        // Update transaksi
        $transaksi->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now()
        ]);

        return redirect()->route('pengembalian')->with('success', 'Buku berhasil dikembalikan!');
    }
}
