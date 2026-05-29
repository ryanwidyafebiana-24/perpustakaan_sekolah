@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Edit Transaksi
</h1>

<div class="card shadow">

    <div class="card-body">

        <form action="/transaksi/{{ $transaksi->id }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Anggota</label>

                <select name="anggota_id"
                    class="form-control">

                    @foreach($anggota as $item)

                    <option value="{{ $item->id }}"
                        {{ $transaksi->anggota_id == $item->id ? 'selected' : '' }}>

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

                    <option value="{{ $item->id }}"
                        {{ $transaksi->buku_id == $item->id ? 'selected' : '' }}>

                        {{ $item->judul }}

                    </option>

                    @endforeach

                </select>

            </div>
            <div class="mb-3">

                <label>Jumlah Pinjam</label>

                <input type="number"
                    name="jumlah_pinjam"
                    value="{{ $transaksi->jumlah_pinjam }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Tanggal Pinjam</label>

                <input type="date"
                    name="tanggal_pinjam"
                    value="{{ $transaksi->tanggal_pinjam }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Tanggal Kembali</label>

                <input type="date"
                    name="tanggal_kembali"
                    value="{{ $transaksi->tanggal_kembali }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select name="status"
                    class="form-control">

                    <option value="dipinjam"
                        {{ $transaksi->status == 'dipinjam' ? 'selected' : '' }}>

                        Dipinjam

                    </option>

                    <option value="dikembalikan"
                        {{ $transaksi->status == 'dikembalikan' ? 'selected' : '' }}>

                        Dikembalikan

                    </option>

                </select>

            </div>

            <button class="btn btn-success">

                Update

            </button>

        </form>

    </div>

</div>

@endsection