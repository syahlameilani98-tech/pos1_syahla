<!-- memanggil file app.php -->
@extends('layouts.app')

<!-- mengirimkan nilai ke title untuk ditampilkan -->
@section('title', 'Dashboard')

<!-- batas awal isi konten -->
@section('content')

@include('layouts.Navbar')

<div class="container">

    <div class="text-center mb-4">
        <h1>
            Ringkasan Hari Ini
            <small class="text-muted">
                ({{ $tanggalHariIni->translatedFormat('l, d F Y') }})
            </small>
        </h1>
    </div>

    @can('viewAny', App\Models\User::class)

    {{-- Today's Sales --}}
    <div class="text-center mb-4">
        <h1>Today's Sales</h1>
    </div>

    <div class="row mb-4 text-center">

        {{-- Total Penjualan --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    Total Nilai Penjualan Hari Ini
                </div>
                <div class="card-body">
                    <h5 class="card-title">
                        Rp {{ number_format($ringkasan['total_penjualan']) }}
                    </h5>
                </div>
            </div>
        </div>

        {{-- Total Transaksi --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    Jumlah Transaksi Hari Ini
                </div>
                <div class="card-body">
                    <h5 class="card-title">
                        {{ $ringkasan['total_transaksi'] }}
                    </h5>
                </div>
            </div>
        </div>

    </div>

    {{-- Cash & Payment --}}
    <div class="row mb-4 text-center">

        <div class="col-md-12">
            <h1>Cash & Payment Status</h1>
        </div>

        {{-- Cash --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3>Total Pembayaran Tunai</h3>
                </div>
                <div class="card-body">
                    <h5 class="card-title">
                        Rp {{ number_format($ringkasan['total_cash']) }}
                    </h5>
                </div>
            </div>
        </div>

        {{-- Non Tunai --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3>Total Pembayaran Non-Tunai</h3>
                </div>
                <div class="card-body">
                    <h5 class="card-title">
                        Rp {{ number_format($ringkasan['total_non_tunai']) }}
                    </h5>
                </div>
            </div>
        </div>

    </div>

    @endcan

    {{-- Inventory --}}
    <div class="row text-center mb-4">

        <div class="col-md-12">
            <h1>Critical Inventory Status</h1>
        </div>

        {{-- Stok Rendah --}}
        <div class="col-md-6">

            <h3>Daftar Produk Stok Rendah</h3>

            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produkStokRendah as $index => $produk)
                    <tr>
                        <td>{{ $produkStokRendah->firstItem() + $index }}</td>
                        <td>{{ $produk->name }}</td>
                        <td>{{ $produk->stok }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-muted text-center">
                            Seluruh produk berada dalam kondisi stok aman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $produkStokRendah->links() }}

        </div>

        {{-- Stok Habis --}}
        <div class="col-md-6">

            <h3>Produk Habis Stok</h3>

            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produkStokHabis as $index => $produk)
                    <tr>
                        <td>{{ $produkStokHabis->firstItem() + $index }}</td>
                        <td>{{ $produk->name }}</td>
                        <td>{{ $produk->stok }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-muted text-center">
                            Seluruh produk berada dalam kondisi stok aman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $produkStokHabis->links() }}

        </div>

    </div>

    {{-- Best Seller --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <h1>Best Seller Products</h1>
        </div>
        <div class="col-md-12">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Stok</th>
                        <th>Unit Terjual</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produkTerlaris as $produk)
                    <tr>
                        <td>{{ $produk->name }}</td>
                        <td>{{ $produk->stok }}</td>
                        <td>{{ $produk->total_terjual }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-muted text-center">
                            Belum ada produk terlaris hari ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection