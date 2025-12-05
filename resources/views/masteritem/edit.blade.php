@extends('layouts.main')
@section('title','Edit Item')
@section('content')
<div class="pagetitle"><h1>Edit Master Item</h1></div>

<div class="card">
  <div class="card-body">
    @if($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('masteritem.update', $item->mi_id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Kode Barang</label>
        <input type="text" name="mi_kode_barang" value="{{ old('mi_kode_barang', $item->mi_kode_barang) }}" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="mi_nama_barang" value="{{ old('mi_nama_barang', $item->mi_nama_barang) }}" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Qty</label>
        <input type="number" name="mi_qty" value="{{ old('mi_qty', $item->mi_qty) }}" class="form-control" min="0" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="mi_harga" value="{{ old('mi_harga', $item->mi_harga) }}" class="form-control" min="0" step="1" required>
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="{{ route('masteritem.index') }}" class="btn btn-secondary ms-2">Batal</a>
    </form>
  </div>
</div>
@endsection
