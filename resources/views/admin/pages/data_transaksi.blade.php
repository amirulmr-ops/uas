@extends('admin.layouts.master')

{{-- isi konten  --}}
@section('konten')
    <!-- ====================================================================================== -->
    <!--  MAIN SECTION -->
    <!-- ====================================================================================== -->

    <!--begin::App Main-->
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="card">
                <div class="card-body">
                    <div class="container-fluid">
                        <!--begin::Row-->
                        <div class="row">
                            <div class="col-sm-6">
                                <h3 class="mb-3">Data Transaksi</h3>
                            </div>
                            <div class="col-sm-6 d-flex flex-column align-items-end">
                                <form class="mt-2">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="keyword"
                                            placeholder="Cari produk...">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                    </div>
                                </form>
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
                                    <tr>
                                        <th>ID transaksi</th>
                                        <th>Nama Pembeli</th>
                                        <th>Tanggal</th>
                                        <th>Total Item</th>
                                        <th>Total Harga</th>
                                    </tr>
                                    <tr>
                                        <td> 101 </td>
                                        <td> Rica </td>
                                        <td> 20-April-2026 </td>
                                        <td> 4 </td>
                                        <td> RP200.000,00 </td>
                                    </tr>
                                </table>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Row-->
                    </div>
                    <!--end::Container-->
                </div>
            </div>
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-end">
                    <li class="page-item">
                        <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        <!--end::App Content-->
    </main>
    <!--end::App Main-->
@endsection
