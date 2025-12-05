@extends('layouts.main')

@section('title','Buat Request Type')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title mb-0">Buat Request Type</h4>
      <small class="text-muted">Buat tipe pengajuan dan jalur approval</small>
    </div>

    <form action="{{ route('request-types.store') }}" method="POST" id="requestTypeForm">
      @csrf

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Kode Request</label>
          <div class="input-group">
            <input id="rt_code" type="text" name="rt_code" readonly class="form-control @error('rt_code') is-invalid @enderror" value="{{ old('rt_code') }}" required>
            <button type="button" id="refreshCodeBtn" class="btn btn-outline-secondary">⟳</button>
          </div>
          @error('rt_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Nama Request Type</label>
          <input type="text" name="rt_name" class="form-control @error('rt_name') is-invalid @enderror" value="{{ old('rt_name') }}" required>
          @error('rt_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="rt_desc" rows="3" class="form-control @error('rt_desc') is-invalid @enderror">{{ old('rt_desc') }}</textarea>
        @error('rt_desc') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <hr>

      <div class="mb-2">
        <h6 class="mb-1">Approval Path (Level)</h6>

        <div class="row g-2 align-items-end mb-2">
          <div class="col-md-3">
            <input id="new_step" type="number" min="1" value="1" class="form-control" placeholder="Level">
          </div>

          <div class="col-md-7">
            <input id="new_role" type="text" class="form-control" placeholder="Role">
          </div>

          <div class="col-md-2 text-end">
            <button id="add-path" type="button" class="btn btn-success w-100">Tambah</button>
          </div>
        </div>
      </div>

      <div class="table-responsive mb-3">
        <table class="table table-bordered align-middle" id="paths-table">
          <thead class="table-light">
            <tr>
              <th style="width:120px">Level</th>
              <th>Role</th>
              <th style="width:80px">Aksi</th>
            </tr>
          </thead>

          <tbody>
            <tr>
              <td><input type="number" name="approval_paths[0][ap_step]" class="form-control" min="1" value="1" required></td>
              <td><input type="text" name="approval_paths[0][ap_role]" class="form-control" required></td>
              <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('request-types.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  async function loadNextCode() {
    const res = await fetch("{{ route('request-types.nextCode') }}");
    const data = await res.json();
    document.getElementById('rt_code').value = data.next;
  }

  if (!document.getElementById('rt_code').value.trim()) {
    loadNextCode();
  }

  document.getElementById('refreshCodeBtn').addEventListener('click', function () {
    loadNextCode();
  });

  let idx = 1;

  document.getElementById('add-path').addEventListener('click', function () {
    const step = document.getElementById('new_step').value;
    const role = document.getElementById('new_role').value.trim();

    if (!role) return alert('Isi role terlebih dahulu.');

    const tbody = document.querySelector('#paths-table tbody');
    const row = document.createElement('tr');

    row.innerHTML = `
      <td><input type="number" name="approval_paths[${idx}][ap_step]" class="form-control" min="1" value="${step}" required></td>
      <td><input type="text" name="approval_paths[${idx}][ap_role]" class="form-control" value="${role}" required></td>
      <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
    `;

    tbody.appendChild(row);

    document.getElementById('new_step').value = parseInt(step) + 1;
    document.getElementById('new_role').value = '';
    idx++;
  });

  document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-row')) {
      e.target.closest('tr').remove();
    }
  });

});
</script>
@endpush
