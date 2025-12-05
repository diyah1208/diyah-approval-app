@extends('layouts.main')

@section('title','Tambah Approval Path')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title mb-0">Tambah Approval Path</h4>
      <small class="text-muted">Atur jalur approval untuk setiap jenis request</small>
    </div>

    <form action="{{ route('approval-paths.store') }}" method="POST" id="approvalPathForm">
      @csrf

      {{-- Row: Request Type + Step --}}
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Request Type <span class="text-danger">*</span></label>
          <select name="ap_rt_code" class="form-select @error('ap_rt_code') is-invalid @enderror" required>
            <option value="" disabled selected>-- Pilih Request Type --</option>
            @foreach($requestTypes as $rt)
              <option value="{{ $rt->rt_code }}" {{ old('ap_rt_code') == $rt->rt_code ? 'selected' : '' }}>
                {{ $rt->rt_name }} ({{ $rt->rt_code }})
              </option>
            @endforeach
          </select>
          @error('ap_rt_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Step <span class="text-danger">*</span></label>
          <input type="number" name="ap_step" class="form-control @error('ap_step') is-invalid @enderror" value="{{ old('ap_step',1) }}" min="1" required>
          @error('ap_step') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      {{-- Row: Role --}}
      <div class="row g-3 mb-3">
        <div class="col-md-12">
          <label class="form-label">Role <span class="text-danger">*</span></label>
          <input type="text" name="ap_role" class="form-control @error('ap_role') is-invalid @enderror" value="{{ old('ap_role') }}" required placeholder="contoh: Manager, Finance, Admin">
          @error('ap_role') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <hr>

      {{-- Catatan kecil / bantuan --}}
      <div class="mb-3">
        <p class="text-muted small mb-0">Pastikan step dan role sesuai urutan approval. Contoh: step 1 = requestor, step 2 = manager, dsb.</p>
      </div>

      {{-- Buttons --}}
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('approval-paths.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Validasi sebelum submit (client-side ringan)
  document.getElementById('approvalPathForm').addEventListener('submit', function(e){
    const rt = this.querySelector('[name="ap_rt_code"]').value;
    const step = this.querySelector('[name="ap_step"]').value;
    const role = this.querySelector('[name="ap_role"]').value.trim();

    if(!rt){
      e.preventDefault();
      alert('Pilih Request Type terlebih dahulu.');
      return false;
    }
    if(!step || Number(step) < 1){
      e.preventDefault();
      alert('Step harus angka >= 1.');
      return false;
    }
    if(!role){
      e.preventDefault();
      alert('Isi Role untuk approval.');
      return false;
    }
  });
});
</script>
@endpush

@endsection
