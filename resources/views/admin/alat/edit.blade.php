@extends('layouts.admin')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h4>Edit Alat Camping</h4>

        </div>

        <div class="card-body">

            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('alat.update',$alat->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label>Kategori</label>

                    <select name="kategori_id" class="form-select">

                        @foreach($kategori as $item)

                            <option value="{{ $item->id }}"
                                {{ $item->id == $alat->kategori_id ? 'selected' : '' }}>

                                {{ $item->nama_kategori }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label>Nama Alat</label>

                    <input type="text"
                           name="nama_alat"
                           class="form-control"
                           value="{{ $alat->nama_alat }}">

                </div>

                <div class="mb-3">

                    <label>Harga Sewa</label>

                    <input type="number"
                           name="harga_sewa"
                           class="form-control"
                           value="{{ $alat->harga_sewa }}">

                </div>

                <div class="mb-3">

                    <label>Stok</label>

                    <input type="number"
                           name="stok"
                           class="form-control"
                           value="{{ $alat->stok }}">

                </div>

                <div class="mb-3">

                    <label>Gambar Lama</label><br>

                    @if($alat->gambar)

                        <img src="{{ asset('gambar/'.$alat->gambar) }}"
                             width="150"
                             class="mb-2">

                    @endif

                    <input type="file"
                           name="gambar"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Deskripsi</label>

                    <textarea
                        name="deskripsi"
                        class="form-control"
                        rows="4">{{ $alat->deskripsi }}</textarea>

                </div>

                <div class="mb-3">

                    <label>Status</label>

                    <select name="status" class="form-select">

                        <option value="Tersedia"
                        {{ $alat->status=='Tersedia'?'selected':'' }}>

                            Tersedia

                        </option>

                        <option value="Tidak Tersedia"
                        {{ $alat->status=='Tidak Tersedia'?'selected':'' }}>

                            Tidak Tersedia

                        </option>

                    </select>

                </div>

                <button class="btn btn-primary">

                    Update

                </button>

                <a href="{{ route('alat.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection