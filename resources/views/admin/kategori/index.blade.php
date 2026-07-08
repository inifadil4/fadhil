@extends('layouts.admin')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Kategori</h2>

        <a href="{{ route('kategori.create') }}" class="btn btn-success">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped bg-white">

        <thead class="table-dark">
            <tr>
                <th width="70">No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($kategori as $item)

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->nama_kategori }}</td>

                <td>{{ $item->deskripsi }}</td>

                <td>

                    <a href="{{ route('kategori.edit',$item->id) }}"
                        class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('kategori.destroy',$item->id) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus?')">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="4" class="text-center">
                    Belum ada data kategori.
                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection