@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Alat Camping</h2>

    <a href="{{ route('alat.create') }}" class="btn btn-primary">
        + Tambah Alat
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
            <th>No</th>
            <th>Nama Alat</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
            <th width="170">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse ($alat as $item)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_alat }}</td>
            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
            <td>Rp {{ number_format($item->harga_sewa,0,',','.') }}</td>
            <td>{{ $item->stok }}</td>
            <td>{{ $item->status }}</td>

            <td>
                <a href="{{ route('alat.edit', $item->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('alat.destroy', $item->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                        Hapus
                    </button>

                </form>
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="7" class="text-center">
                Belum ada data alat camping.
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

@endsection