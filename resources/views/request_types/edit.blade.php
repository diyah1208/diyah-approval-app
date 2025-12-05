@extends('layouts.main')

@section('title','Edit Request Type')

@section('content')
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Edit Request Type</h5>

        <form action="{{ route('request-types.update', $item) }}" method="POST" id="rtForm" class="mt-3">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label">Kode Request</label>
            <input id="rt_code" type="text" name="rt_code" class="form-control @error('rt_code') is-invalid @enderror" value="{{ old('rt_code', $item->rt_code) }}" required>
            @error('rt_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Nama Request Type</label>
            <input type="text" name="rt_name" class="form-control @error('rt_name') is-invalid @enderror" value="{{ old('rt_name', $item->rt_name) }}" required>
            @error('rt_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="rt_desc" rows="3" class="form-control @error('rt_desc') is-invalid @enderror">{{ old('rt_desc', $item->rt_desc) }}</textarea>
            @error('rt_desc') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="d-flex gap-2">
            <a href="{{ route('request-types.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Update</button>
          </div>
        </form>

      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Approval Paths untuk: <strong>{{ $item->rt_name }} ({{ $item->rt_code }})</strong></h5>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('approval-paths.store') }}" method="POST" id="addPathForm" class="row g-2 mb-3">
          @csrf
          <input type="hidden" name="ap_rt_code" value="{{ $item->rt_code }}">

          <div class="col-4">
            <input id="ap_step" name="ap_step" type="number" min="1" class="form-control" placeholder="Step" required>
          </div>

          <div class="col-6">
            <input id="ap_role" name="ap_role" type="text" class="form-control" placeholder="Role (e.g. Manager)" required>
          </div>

          <div class="col-2 d-grid">
            <button class="btn btn-success" id="btnAddPath" type="submit">Tambah</button>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-sm table-striped" id="pathsList">
            <thead>
              <tr>
                <th style="width:40px">#</th>
                <th style="width:90px">Step</th>
                <th>Role</th>
                <th style="width:120px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($item->approvalPaths->sortBy('ap_step') as $idx => $ap)
                <tr data-id="{{ $ap->ap_id }}">
                  <td>{{ $idx+1 }}</td>
                  <td>{{ $ap->ap_step }}</td>
                  <td>{{ $ap->ap_role }}</td>
                  <td>
                    <a href="{{ route('approval-paths.edit', $ap) }}" class="btn btn-sm btn-secondary">Edit</a>

                    <form action="{{ route('approval-paths.destroy', $ap) }}" method="POST" class="d-inline-block delete-path-form" onsubmit="return confirm('Hapus path ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="4" class="text-center">Belum ada approval path</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  function getMaxStep() {
    const rows = document.querySelectorAll('#pathsList tbody tr[data-id]');
    let max = 0;
    rows.forEach(r => {
      const stepCell = r.children[1];
      const v = parseInt(stepCell.textContent) || 0;
      if (v > max) max = v;
    });
    return max;
  }

  const apStepInput = document.getElementById('ap_step');
  const next = getMaxStep() + 1;
  if (apStepInput) apStepInput.value = next > 0 ? next : 1;

  const addForm = document.getElementById('addPathForm');
  addForm.addEventListener('submit', function (e) {
    const role = document.getElementById('ap_role').value.trim();
    if (!role) {
      e.preventDefault();
      alert('Isi role terlebih dahulu.');
      return false;
    }
  });

  const rtCodeInput = document.getElementById('rt_code');
  rtCodeInput?.addEventListener('input', function () {
    document.querySelectorAll('input[name="ap_rt_code"]').forEach(i => i.value = this.value);
  });

  const tbody = document.querySelector('#pathsList tbody');
  new MutationObserver(function () {
    const rows = tbody.querySelectorAll('tr');
    rows.forEach((r,i)=> {
      const firstTd = r.querySelector('td');
      if (firstTd) firstTd.textContent = i+1;
    });
  }).observe(tbody, { childList: true, subtree: false });

});
</script>
@endpush
