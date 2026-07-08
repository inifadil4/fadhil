@extends('layouts.app')

@section('content')

<div class="container mt-4">

<div class="card">

<div class="card-header bg-success text-white">

<h4>Form Penyewaan</h4>

</div>

<div class="card-body">

<form action="{{ route('sewa.store') }}" method="POST">

@csrf

<input type="hidden"
name="alat_id"
value="{{ $alat->id }}">

<div class="mb-3">

<label>Nama Alat</label>

<input type="text"
class="form-control"
value="{{ $alat->nama_alat }}"
readonly>

</div>

<div class="mb-3">

<label>Harga / Hari</label>

<input type="text"
class="form-control"
value="Rp {{ number_format($alat->harga_sewa) }}"
readonly>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input type="number"
name="jumlah"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Tanggal Sewa</label>

<input type="date"
name="tanggal_sewa"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Tanggal Kembali</label>

<input type="date"
name="tanggal_kembali"
class="form-control"
required>

</div>

<button class="btn btn-success">

Sewa Sekarang

</button>

</form>

</div>

</div>

</div>

@endsection