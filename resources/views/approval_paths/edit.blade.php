@extends('layouts.main')

@section('title','Edit Approval Path')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Edit Approval Path</h5>

    <form action="{{ route('approval-paths.update', $item) }}" method="POST" class="mt-3">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Request Type</label>
        <select name="ap_rt_code" class="form-select @error('ap_rt_code') is-invalid @enderror" required>
          <option value="">-- Pilih Request Type --</option>
          @foreach($requestTypes as $rt)
            <option value="{{ $rt->rt_code }}" {{ old('ap_rt_code', $item->ap_rt_code) == $rt->rt_code ? 'selected' : '' }}>
              {{ $rt->rt_name }} ({{ $rt->rt_code }})
            </option>
          @endforeach
        </select>
        @error('ap_rt_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Step</label>
        <input type="number" name="ap_step" class="form-control @error('ap_step') is-invalid @enderror" value="{{ old('ap_step', $item->ap_step) }}" min="1" required>
        @error('ap_step') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Role</label>
        <input type="text" name="ap_role" class="form-control @error('ap_role') is-invalid @enderror" value="{{ old('ap_role', $item->ap_role) }}" required>
        @error('ap_role') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="d-flex gap-2">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
        <button class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
