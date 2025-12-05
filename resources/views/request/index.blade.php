@extends('layouts.main')

@section('title','Daftar Request')

@push('styles')
<!-- DataTables Bootstrap 5 -->
<link rel="stylesheet" 
      href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">

<!-- Responsive -->
<link rel="stylesheet" 
      href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<!-- Buttons -->
<link rel="stylesheet" 
      href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
@endpush

@section('content')
<div class="pagetitle">
  <h1>Daftar Pengajuan</h1>
</div>

<div class="card">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mt-3">
      <h5 class="card-title">List Pengajuan</h5>
      <a href="{{ route('request.create') }}" class="btn btn-success btn-sm">+ Buat Request</a>
    </div>

    <div class="table-responsive mt-3">
      <table id="requestTable" class="table table-striped table-bordered nowrap" width="100%">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Requester</th>
            <th>Tipe Request</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
          @foreach($requests as $i => $req)
          <tr>
            <td></td>
            <td>{{ $req->req_code }}</td>
            <td>{{ $req->requester->name ?? '-' }}</td>
            <td>{{ $req->requestType->rt_name ?? $req->req_rt_code }}</td>
            <td>Rp {{ number_format($req->req_total,0,',','.') }}</td>

            <td>
              @if($req->req_status == 'pending')
                <span class="badge bg-warning text-dark">Pending</span>
              @elseif($req->req_status == 'approved')
                <span class="badge bg-success">Approved</span>
              @else
                <span class="badge bg-danger">Rejected</span>
              @endif
            </td>

            <td>{{ $req->created_at->format('Y-m-d H:i') }}</td>

            <td>
              <a href="{{ route('request.show', $req->req_id) }}" 
                 class="btn btn-sm btn-info">Detail</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

<!-- Responsive -->
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<!-- Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {

    let table = $('#requestTable').DataTable({
        responsive: true,
        pageLength: 10,
        dom: 'Bfrtip',
        buttons: ['copy','csv','excel','pdf','print'],
        columnDefs: [
            { orderable: false, targets: [0, -1] }
        ],
        order: [[6, 'desc']],
        drawCallback: function() {
            var api = this.api();
            api.column(0).nodes().each(function(cell, i) {
                cell.innerHTML = api.page.info().start + i + 1;
            });
        }
    });

});
</script>
@endpush
