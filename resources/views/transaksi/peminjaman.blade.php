@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Data Peminjaman
</h1>

<a href="/peminjaman/create"
    class="btn btn-primary mb-3">

    Tambah Peminjaman

</a>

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
                    <th>Kode</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                @foreach($peminjaman as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <span class="badge badge-primary">
                            {{ $item->kode_peminjaman }}
                        </span>
                    </td>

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

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection