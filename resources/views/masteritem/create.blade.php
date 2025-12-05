@extends('layouts.main')

@section('title','Tambah Item')

@section('content')
<div class="pagetitle"><h1>Tambah Master Item</h1></div>

<div class="card">
  <div class="card-body">
    @if($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('masteritem.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label class="form-label">Kode Barang (otomatis)</label>
        <input type="text" name="mi_kode_barang" value="{{ $nextCode }}" class="form-control" readonly>
      </div>

      <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="mi_nama_barang" class="form-control" value="{{ old('mi_nama_barang') }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Qty</label>
        <input type="number" name="mi_qty" class="form-control" value="{{ old('mi_qty',0) }}" min="0" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="mi_harga" class="form-control" value="{{ old('mi_harga',0) }}" min="0" step="1" required>
      </div>

      <button class="btn btn-primary">Simpan</button>
      <a href="{{ route('masteritem.index') }}" class="btn btn-secondary ms-2">Batal</a>
    </form>
  </div>
</div>
@endsection
