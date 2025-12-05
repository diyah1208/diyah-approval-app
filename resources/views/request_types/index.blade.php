@extends('layouts.main')

@section('title','Daftar Request Type')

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
  <h1>Daftar Request Type</h1>
</div>

<div class="card">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mt-3">
      <h5 class="card-title">List Request Type</h5>
      <a href="{{ route('request-types.create') }}" class="btn btn-success btn-sm">+ Buat Request Type</a>
    </div>

    <div class="table-responsive mt-3">
      <table id="requestTypeTable" class="table table-striped table-bordered nowrap" style="width:100%">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Code</th>
            <th>Name</th>
            <th>Description</th>
            <th>Level</th>
            <th>Created</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
          @foreach($items as $i => $it)
          <tr>
            <td></td>
            <td>{{ $it->rt_code }}</td>
            <td>{{ $it->rt_name }}</td>
            <td>{{ \Illuminate\Support\Str::limit($it->rt_desc, 80) }}</td>
            <td>{{ $it->approvalPaths->count() }}</td>
            <td>{{ $it->created_at ? $it->created_at->format('Y-m-d H:i') : '-' }}</td>
            <td>
              <a href="{{ route('request-types.edit', $it) }}" class="btn btn-sm btn-info">Edit</a>

              <form action="{{ route('request-types.destroy', $it) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin menghapus Request Type ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{-- Jika ingin tetap pakai pagination server-side, tampilkan links di bawah (opsional) --}}
      {{-- {{ $items->links() }} --}}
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

    let table = $('#requestTypeTable').DataTable({
        responsive: true,
        pageLength: 10,
        dom: 'Bfrtip',
        buttons: ['copy','csv','excel','pdf','print'],
        columnDefs: [
            { orderable: false, targets: [0, -1] }
        ],
        order: [[5, 'desc']], // sort by created_at column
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
