@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h3>Riwayat Penyewaan</h3>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<table class="table table-bordered">

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Kembali</th>
<th>Total</th>
<th>Status</th>

</tr>

@foreach($penyewaan as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->tanggal_sewa }}</td>

<td>{{ $item->tanggal_kembali }}</td>

<td>

Rp {{ number_format($item->total_harga,0,',','.') }}

</td>

<td>

{{ $item->status }}

</td>

</tr>

@endforeach

</table>

</div>

@endsection