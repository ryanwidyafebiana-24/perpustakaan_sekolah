@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Data Transaksi
</h1>

@if(auth()->user()->role == 'admin')

<a href="/transaksi/create"
    class="btn btn-primary mb-3">

    Tambah Transaksi

</a>

@endif

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

@if(session('error'))

<div class="alert alert-danger">

    {{ session('error') }}

</div>

@endif

<div class="card shadow">

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>

                    @if(auth()->user()->role == 'admin')
                    <th>Aksi</th>
                    @endif

                </tr>

            </thead>

            <tbody>

                @foreach($transaksi as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->anggota->nama }}</td>

                    <td>{{ $item->buku->judul }}</td>

                    <td>{{ $item->jumlah_pinjam }}</td>

                    <td>{{ $item->tanggal_pinjam }}</td>

                    <td>{{ $item->tanggal_kembali }}</td>

                    <td>

                        @if($item->status == 'dipinjam')

                        <span class="badge badge-warning">

                            Dipinjam

                        </span>

                        @else

                        <span class="badge badge-success">

                            Dikembalikan

                        </span>

                        @endif

                    </td>

                    @if(auth()->user()->role == 'admin')

                    <td>

                        <a href="/transaksi/{{ $item->id }}/edit"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form action="/transaksi/{{ $item->id }}"
                            method="POST"
                            style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">

                                Hapus

                            </button>

                        </form>

                    </td>

                    @endif

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection