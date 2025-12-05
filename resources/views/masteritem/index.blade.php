@extends('layouts.main')

@section('title','Master Item')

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
  <h1>Master Item</h1>
</div>

<div class="card">
  <div class="card-body">

    {{-- Success & Error Message --}}
    @if(session('success'))
      <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger mt-3">{{ $errors->first() }}</div>
    @endif


    {{-- Header Action --}}
    <div class="d-flex justify-content-between align-items-center mt-4">
      <h5 class="card-title">Daftar Master Item</h5>

      <div class="d-flex gap-2 align-items-center">

        {{-- Button: Tambah Item --}}
        <a href="{{ route('masteritem.create') }}" class="btn btn-primary btn-sm">
          + Tambah
        </a>

        {{-- Download Template Excel --}}
        <a href="{{ route('masteritem.template') }}" class="btn btn-secondary btn-sm">
          Unduh Template 
        </a>

        {{-- Import Excel --}}
        <form action="{{ route('masteritem.import') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="input-group input-group-sm">
            <input type="file" name="file" class="form-control" accept=".xls,.xlsx" required>
            <button class="btn btn-success">Import Excel</button>
          </div>
        </form>

      </div>
    </div>


    {{-- TABLE --}}
    <div class="table-responsive mt-3">
      <table id="itemTable" class="table table-striped table-bordered nowrap" width="100%">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
          @foreach($items as $i => $it)
          <tr>
            <td></td>
            <td>{{ $it->mi_kode_barang }}</td>
            <td>{{ $it->mi_nama_barang }}</td>
            <td>{{ $it->mi_qty }}</td>
            <td>Rp {{ number_format($it->mi_harga,0,',','.') }}</td>
            <td>

              {{-- Edit --}}
              <a href="{{ route('masteritem.edit', $it->mi_id) }}"
                 class="btn btn-warning btn-sm">
                Edit
              </a>

              {{-- Delete --}}
              <form action="{{ route('masteritem.delete', $it->mi_id) }}"
                    method="POST" class="d-inline">
                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus item ini?')">
                  Hapus
                </button>
              </form>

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

    let table = $('#itemTable').DataTable({
        responsive: true,
        pageLength: 10,

        dom: 'Bfrtip',
        buttons: ['copy','csv','excel','pdf','print'],

        columnDefs: [
            { orderable: false, targets: [0, -1] }
        ],

        order: [[1, 'asc']],            // Order by kode barang

        drawCallback: function() {
            let api = this.api();
            api.column(0).nodes().each(function(cell, i) {
                cell.innerHTML = api.page.info().start + i + 1;
            });
        }
    });

});
</script>
@endpush
