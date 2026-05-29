@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Tambah Transaksi
</h1>

<div class="card shadow">

    <div class="card-body">

        <form action="/transaksi" method="POST">

            @csrf

            <div class="mb-3">

                <label>Anggota</label>

                <select name="anggota_id"
                    class="form-control">

                    @foreach($anggota as $item)

                    <option value="{{ $item->id }}">

                        {{ $item->nama }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Buku</label>

                <select name="buku_id"
                    class="form-control">

                    @foreach($buku as $item)

                    <option value="{{ $item->id }}">

                        {{ $item->judul }}

                    </option>

                    @endforeach

                </select>

            </div>
            <div class="mb-3">

                <label>Jumlah Pinjam</label>

                <input type="number"
                    name="jumlah_pinjam"
                    class="form-control"
                    min="1">

            </div>

            <div class="mb-3">

                <label>Tanggal Kembali</label>

                <input type="date"
                    name="tanggal_kembali"
                    class="form-control"
                    value="{{ date('Y-m-d', strtotime('+7 days')) }}">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select name="status"
                    class="form-control">

                    <option value="dipinjam">
                        Dipinjam
                    </option>

                    <option value="dikembalikan">
                        Dikembalikan
                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                Simpan

            </button>

        </form>

    </div>

</div>

@endsection