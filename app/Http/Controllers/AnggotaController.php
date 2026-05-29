<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::all();

        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'nama' => 'required',
            'kelas' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:3'

        ]);

        // SIMPAN USER
        $user = User::create([

            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'

        ]);

        // SIMPAN ANGGOTA
        Anggota::create([

            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat

        ]);
        

        return redirect('/anggota')
            ->with('success', 'Data anggota berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $anggota = Anggota::findOrFail($id);

        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, string $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([

            'nama' => 'required',
            'kelas' => 'required',
            'alamat' => 'required'

        ]);

        $anggota->update([

            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat

        ]);

        return redirect('/anggota')
            ->with('success', 'Data anggota berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);

        $anggota->delete();

        return redirect('/anggota')
            ->with('success', 'Data anggota berhasil dihapus');
    }
}