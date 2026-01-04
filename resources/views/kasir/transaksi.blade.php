@extends('kasir.layouts.master')

@section('konten')
    <main class="app-main">
        <div class="container-fluid">
            <h3 class="mb-4">Transaksi Kasir</h3>

            <div class="row">
                @foreach ($produk as $item)
                    <div class="col-md-3 mb-3">
                        <div class="card shadow-sm">
                            <img src="{{ asset('storage/produk/' . $item->gambar) }}" class="card-img-top"
                                style="height:150px; object-fit:cover;">


                            <div class="card-body text-center">
                                <h6>{{ $item->nama_produk }}</h6>
                                <p>Rp {{ number_format($item->harga) }}</p>


                                <button class="btn btn-primary btn-sm"
                                    onclick="tambah(
        {{ $item->id }},
        {{ (int) $item->harga }},
        '{{ $item->nama_produk }}'
    )">
                                    Tambah
                                </button>


                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            <hr>

            <form action="{{ url('/kasir/transaksi') }}" method="POST">
                @csrf
                <input type="hidden" name="total_harga" id="total_harga">

                <h4>Total: Rp <span id="total">0</span></h4>

                <button class="btn btn-success mt-3">
                    Simpan Transaksi
                </button>
            </form>
        </div>
    </main>

    <script>
        let total = 0;

        function tambah(harga) {
            total += harga;
            document.getElementById('total').innerText = total;
            document.getElementById('total_harga').value = total;
        }
    </script>
@endsection
