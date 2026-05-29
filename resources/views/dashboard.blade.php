@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Dashboard
</h1>

<div class="row">

    <div class="col-xl-4 col-md-6 mb-4">

        <div class="card border-left-primary shadow h-100 py-2">

            <div class="card-body">

                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">

                    Total Buku

                </div>

                <div class="h5 mb-0 font-weight-bold text-gray-800">

                    {{ $totalBuku }}

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-4 col-md-6 mb-4">

        <div class="card border-left-success shadow h-100 py-2">

            <div class="card-body">

                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">

                    Anggota

                </div>

                <div class="h5 mb-0 font-weight-bold text-gray-800">

                    {{ $totalAnggota }}

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-4 col-md-6 mb-4">

        <div class="card border-left-danger shadow h-100 py-2">

            <div class="card-body">

                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">

                    Transaksi

                </div>

                <div class="h5 mb-0 font-weight-bold text-gray-800">

                    {{ $totalTransaksi }}

                </div>

            </div>

        </div>

    </div>
    

</div>

@endsection