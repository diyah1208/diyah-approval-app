@extends('layouts.main')

@section('title','Detail Request')

@section('content')
<div class="card">
  <div class="card-body">

    {{-- Header (rapi & modern) --}}
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded" 
         style="background:#f8f9fa; border:1px solid #e3e6ea;">
      <div>
        <h4 class="mb-1 fw-bold">Detail Request - {{ $req->req_code }}</h4>
        <div class="small text-muted">
          Dibuat oleh: <strong>{{ $req->requester->name ?? '-' }}</strong>
          <span class="mx-2">|</span>
          Tipe: <strong>{{ $req->requestType->rt_name ?? $req->req_rt_code }}</strong>
          <span class="mx-2">|</span>
          Tanggal: <strong>{{ optional($req->created_at)->format('Y-m-d H:i') }}</strong>
        </div>
      </div>

      <div class="text-end">
        <span class="badge px-3 py-2 fs-6
            {{ $req->req_status == 'pending' ? 'bg-warning text-dark' : ($req->req_status == 'approved' ? 'bg-success' : 'bg-danger') }}">
          {{ ucfirst($req->req_status) }}
        </span>

        <div class="mt-2">
          <a href="{{ route('request.index') }}" class="btn btn-sm btn-secondary px-3">Kembali</a>
        </div>
      </div>
    </div>

    {{-- Catatan --}}
    @if($req->req_note)
      <div class="mb-3">
        <strong>Catatan:</strong>
        <div class="border p-2 rounded bg-white">{{ $req->req_note }}</div>
      </div>
    @endif

    {{-- Detail Items --}}
    <div class="mb-4">
      <h6 class="mb-3">Detail Item</h6>
      <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered mb-0">
          <thead class="table-light">
            <tr>
              <th style="width:50px">#</th>
              <th>Deskripsi</th>
              <th style="width:90px">Qty</th>
              <th style="width:150px">Harga</th>
              <th style="width:180px">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @forelse($req->items as $i => $it)
              <tr>
                <td class="align-middle">{{ $i + 1 }}</td>
                <td class="align-middle">{{ $it->ritem_description ?? ($it->masterItem->mi_nama_barang ?? '-') }}</td>
                <td class="align-middle text-center">{{ $it->ritem_qty }}</td>
                <td class="align-middle text-end">Rp {{ number_format($it->ritem_price,0,',','.') }}</td>
                <td class="align-middle text-end">Rp {{ number_format($it->ritem_subtotal,0,',','.') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted">Tidak ada item</td>
              </tr>
            @endforelse
          </tbody>
          <tfoot>
            <tr>
              <td colspan="4" class="text-end fw-bold">Total</td>
              <td class="fw-bold text-end">Rp {{ number_format($req->req_total ?? 0,0,',','.') }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    {{-- Approval timeline --}}
    <div class="mb-4">
      <h6 class="mb-3">Approval Timeline</h6>

      @if($req->approvals->isEmpty())
        <div class="alert alert-secondary">Approval path belum dibuat untuk request ini.</div>
      @else
        <div class="list-group">
          @foreach($req->approvals->sortBy('appr_level') as $ap)
            <div class="list-group-item d-flex justify-content-between align-items-start">
              <div>
                <div class="fw-bold">Level {{ $ap->appr_level }} — {{ ucfirst($ap->appr_role) }}</div>
                <div class="small text-muted mt-1">
                  Status:
                  @if($ap->appr_status === 'approved')
                    <span class="badge bg-success">Approved</span>
                  @elseif($ap->appr_status === 'rejected')
                    <span class="badge bg-danger">Rejected</span>
                  @else
                    <span class="badge bg-warning text-dark">Pending</span>
                  @endif

                  @if($ap->appr_approver_id)
                    &nbsp;— oleh {{ optional($ap->approver)->name }}
                  @endif

                  @if(!empty($ap->appr_comment))
                    <div class="mt-1"><small><strong>Catatan:</strong> {{ $ap->appr_comment }}</small></div>
                  @endif

                  @if($ap->appr_acted_at)
                    <div class="mt-1">{{ optional($ap->appr_acted_at)->format('Y-m-d H:i') }}</div>
                  @endif
                </div>
              </div>

              <div class="text-end small">
                @if($ap->appr_approved_at)
                  <div>{{ optional($ap->appr_approved_at)->format('Y-m-d H:i') }}</div>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>

    {{-- Action Approval --}}
    @php
      $user = auth()->user();
      $userRole = strtolower($user->role ?? '');
      $myPending = $req->approvals->first(function($ap) use ($userRole){
          return strtolower($ap->appr_role) === $userRole && $ap->appr_status === 'pending';
      });
      $canAct = (bool) $myPending;
    @endphp

    @if($canAct)
      <div class="card mt-3">
        <div class="card-body">
          <h6 class="mb-3">Action Approval (Anda sebagai: {{ $user->role }})</h6>

          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif
          @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
          @endif

          <div class="d-flex gap-2">
            {{-- Approve --}}
            <form method="POST" action="{{ route('request.approve', $req->req_id) }}">
              @csrf
              <button type="submit" class="btn btn-success">Approve</button>
            </form>

            {{-- Reject (modal trigger) --}}
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">Reject</button>
          </div>

          {{-- Reject Modal --}}
          <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
              <form method="POST" action="{{ route('request.reject', $req->req_id) }}">
                @csrf
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Alasan Reject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="mb-3">
                      <label class="form-label">Catatan / Alasan</label>
                      <textarea name="reason" class="form-control" rows="4" required></textarea>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Kirim Reject</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
    @endif

  </div>
</div>
@endsection
