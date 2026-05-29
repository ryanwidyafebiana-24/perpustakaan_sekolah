<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;


class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $buku = Buku::where('judul', 'like', "%" . $search . "%")
            ->orWhere('penulis', 'like', "%" . $search . "%")
            ->get();

        return view('buku.index', compact(
            'buku',
            'search'
        ));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        Buku::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
        ]);

        return redirect('/buku')
            ->with('success', 'Data buku berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);

        $buku->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
        ]);

        return redirect('/buku')
            ->with('success', 'Data buku berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect('/buku')
            ->with('success', 'Data buku berhasil dihapus');
    }
}
