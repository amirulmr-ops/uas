@extends('admin.layouts.master')

@section('konten')
    <main class="app-main">
        <div class="container-fluid">

            <h3>Edit Produk</h3>

            <form action="{{ url('/data_produk/' . $produk->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}">
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-select">
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}" {{ $produk->kategori_id == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}">
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="tersedia" {{ $produk->status == 'tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="habis" {{ $produk->status == 'habis' ? 'selected' : '' }}>
                            Habis
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Gambar Lama</label><br>
                    <img src="{{ asset('storage/produk/' . $produk->gambar) }}" width="120">
                </div>

                <div class="mb-3">
                    <label>Ganti Gambar (opsional)</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <button class="btn btn-primary btn-sm">Update</button>
            </form>

        </div>
    </main>
@endsection
