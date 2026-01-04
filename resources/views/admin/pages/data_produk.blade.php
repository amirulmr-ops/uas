@extends('admin.layouts.master')

@section('konten')
    <!-- ====================================================================================== -->
    <!--  MAIN SECTION -->
    <!-- ====================================================================================== -->

    <!--begin::App Main-->
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-3">Data Produk</h3>
                        <a href="/data_produk/tambah">
                            <button class="btn btn-primary btn-sm mb-3">Tambah Data</button>
                        </a>
                        <div class="alert alert-primary">
                            <b> Nama Toko :</b>
                            <br> <b>Alamat :</b>
                            <br> <b>Tipe Toko : </b>
                        </div>
                    </div>
                    <div class="col-sm-6 d-flex flex-column align-items-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Data Produk</li>
                        </ol>
                        <form method="GET" action="">
                            <div class="row mb-3">
                                <div class="col-md-7">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Cari nama produk..." value="">
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-primary">Cari</button>
                                </div>
                            </div>
                        </form>
                        <div class="mt-3">
                            {{ $produk->links() }}
                        </div>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <!--begin::Col-->
                    <div class="col">
                        <!-- =============== ISI TABEL ADA DI SINI =============== -->
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Produk</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Gambar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($produk as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama_produk }}</td>
                                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td>
                                            @if ($item->status === 'tersedia')
                                                <span class="badge bg-success">Tersedia</span>
                                            @else
                                                <span class="badge bg-danger">Habis</span>
                                            @endif
                                        </td>
                                        <td>
                                            img {{ $item->gambar ?? '-' }}
                                        </td>
                                        <td>
                                            <a href="{{ url('/data_produk/' . $item->id . '/edit') }}"
                                                class="btn btn-warning btn-sm">
                                                ✏️ Edit
                                            </a>

                                            <form action="{{ url('/data_produk/' . $item->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin mau hapus produk ini?')">
                                                    ❌ Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Data produk kosong</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </main>
    <!--end::App Main-->
@endsection
