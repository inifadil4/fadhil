@extends('layouts.admin')

@section('content')

<div class="container">

    <h2 class="mb-4">Tambah Kategori</h2>

    <form action="{{ route('kategori.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama Kategori</label>

            <input
                type="text"
                name="nama_kategori"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>

            <textarea
                name="deskripsi"
                class="form-control"
                rows="4"></textarea>
        </div>

        <button class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('kategori.index') }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

@endsection