@extends('layouts.admin')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h4>Tambah Alat Camping</h4>

        </div>

        <div class="card-body">

            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('alat.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label class="form-label">Kategori</label>

                    <select name="kategori_id" class="form-select" required>

                        <option value="">-- Pilih Kategori --</option>

                        @foreach($kategori as $item)

                            <option value="{{ $item->id }}">

                                {{ $item->nama_kategori }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">Nama Alat</label>

                    <input type="text"
                           name="nama_alat"
                           class="form-control"
                           value="{{ old('nama_alat') }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Harga Sewa / Hari</label>

                    <input type="number"
                           name="harga_sewa"
                           class="form-control"
                           value="{{ old('harga_sewa') }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Stok</label>

                    <input type="number"
                           name="stok"
                           class="form-control"
                           value="{{ old('stok') }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Upload Gambar</label>

                    <input type="file"
                           name="gambar"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label">Deskripsi</label>

                    <textarea name="deskripsi"
                              rows="4"
                              class="form-control">{{ old('deskripsi') }}</textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">Status</label>

                    <select name="status" class="form-select">

                        <option value="Tersedia">Tersedia</option>

                        <option value="Tidak Tersedia">Tidak Tersedia</option>

                    </select>

                </div>

                <button class="btn btn-success">

                    Simpan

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