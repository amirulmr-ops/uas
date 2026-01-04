@extends('admin.layouts.master')
@section('konten')
    <!--begin::App Main-->
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-3">Dashboard Produk</h3>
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
                        <hr>
                        <div class="col">
                            <!-- =============== ISI konten =============== -->
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="card shadow-sm">
                                        <div class="card-body">
                                            <small>Total Produk Terjual</small>
                                            <h3>15</h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="card shadow-sm">
                                        <div class="card-body">
                                            <small>Total Transaksi</small>
                                            <h3>7</h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="card shadow-sm">
                                        <div class="card-body">
                                            <small>Total Pendapatan</small>
                                            <h3>Rp 355.000 </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card shadow-sm">
                                <div class="card-header">
                                    <strong>Transaksi Terbaru</strong>
                                </div>
                                <div class="card-body p-0">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>ID Transaksi</th>
                                                <th>Nama Pembeli</th>
                                                <th>Tanggal</th>
                                                <th>Status</th>
                                                <th>Total Harga</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- @foreach () --}}
                                                <tr>
                                                    <td> 1 </td>
                                                    <td> Ricard</td>
                                                    <td> 05-01-2025</td>
                                                    <td> tersedia </td>
                                                    <td>Rp 200.000</td>
                                                </tr>
                                            {{-- @endforeach --}}
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer text-end">
                                    <a href="/data-transaksi" class="btn btn-sm btn-primary">Lihat Semua</a>
                                </div>
                            </div>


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
