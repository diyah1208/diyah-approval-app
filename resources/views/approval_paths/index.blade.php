@extends('layouts.main')

@section('title','Approval Paths')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="card">
  <div class="card-body">

    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded"
        style="background:#f8f9fa; border:1px solid #e3e6ea;">
      <div>
        <h4 class="mb-1 fw-bold">Approval Paths</h4>
        <div class="small text-muted">Daftar jalur approval per jenis request</div>
      </div>
      <div>
        <a href="{{ route('approval-paths.create') }}" class="btn btn-primary">Tambah Approval Path</a>
      </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Table --}}
    <div class="table-responsive">
      <table id="approvalTable" class="table table-bordered align-middle table-striped">
        <thead class="table-light">
          <tr>
            <th style="width:50px">#</th>
            <th>Request Type</th>
            <th style="width:120px">Step</th>
            <th>Role</th>
            <th style="width:180px">Aksi</th>
          </tr>
        </thead>

        <tbody>
          @forelse($items as $i => $ap)
            <tr>
              {{-- nomor akan dihitung oleh DataTables, tapi kita beri fallback --}}
              <td>{{ $items->firstItem() + $i }}</td>

              <td>
                <strong>{{ optional($ap->requestType)->rt_name ?? '-' }}</strong><br>
                <span class="text-muted small">{{ $ap->ap_rt_code }}</span>
              </td>

              <td class="text-center">{{ $ap->ap_step }}</td>

              <td>{{ $ap->ap_role }}</td>

              <td class="text-center">
                <a href="{{ route('approval-paths.edit', $ap->ap_id) }}"
                   class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('approval-paths.destroy', $ap->ap_id) }}"
                      method="POST"
                      class="d-inline-block"
                      onsubmit="return confirm('Hapus approval path ini?');">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted">Belum ada approval path.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Laravel pagination (disembunyikan, DataTables akan handle paging client-side) --}}
    <div class="mt-3 d-none" id="laravelPagination">
      {{ $items->links() }}
    </div>

  </div>
</div>
@endsection

@push('scripts')
<!-- jQuery (required by DataTables) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // initialize DataTable
  const table = $('#approvalTable').DataTable({
    responsive: true,
    order: [[1, 'asc'], [2, 'asc']], // order by Request Type then Step
    columnDefs: [
      { orderable: false, targets: 4 } // disable ordering on aksi column (index starts at 0)
    ],
    pageLength: 15,
    lengthMenu: [ [10, 15, 25, 50, 100], [10, 15, 25, 50, 100] ],
    // optional: set language to Indonesian (basic)
    language: {
      search: "Cari:",
      lengthMenu: "Tampilkan _MENU_",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
      infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
      paginate: {
        previous: "Sebelumnya",
        next: "Selanjutnya"
      },
      zeroRecords: "Tidak ditemukan data yang sesuai"
    }
  });

  // jika kamu ingin mengganti nomor baris agar akurat saat ordering/paging:
  table.on('order.dt search.dt draw.dt', function () {
    table.column(0, {search:'applied', order:'applied'}).nodes().each(function (cell, i) {
      cell.innerHTML = i + 1;
    });
  }).draw();
});
</script>
@endpush
