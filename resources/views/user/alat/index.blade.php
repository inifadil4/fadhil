@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4">
        Daftar Alat Camping
    </h2>

    <div class="row">

        @foreach($alat as $item)

        <div class="col-md-4 mb-4">

            <div class="card shadow h-100">

                @if($item->gambar)

                    <img src="{{ asset('gambar/'.$item->gambar) }}"
                         class="card-img-top"
                         style="height:250px;object-fit:cover;">

                @else

                    <img src="https://via.placeholder.com/300x250"
                         class="card-img-top">

                @endif

                <div class="card-body">

                    <h5>{{ $item->nama_alat }}</h5>

                    <p>

                        <strong>Kategori :</strong><br>

                        {{ $item->kategori->nama_kategori }}

                    </p>

                    <p>

                        <strong>Harga :</strong>

                        Rp {{ number_format($item->harga_sewa,0,',','.') }}/Hari

                    </p>

                    <p>

                        <strong>Stok :</strong>

                        {{ $item->stok }}

                    </p>

                    <p>

                        {{ $item->deskripsi }}

                    </p>

                </div>

                <div class="card-footer">

                    <a href="{{ route('sewa.create',$item->id) }}"
                       class="btn btn-success w-100">

                        Sewa Sekarang

                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection