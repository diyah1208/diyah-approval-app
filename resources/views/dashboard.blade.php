@extends('layouts.main')

@section('title','Dashboard')

@push('styles')
<link rel="stylesheet"
      href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet"
      href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<!-- Bootstrap Icons untuk ikon kalender -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  /* Filter bar tanpa card: simple, rapi, dan responsif */
  .filter-bar {
    padding: 12px 16px;
    margin-bottom: 1rem;
    border-radius: .6rem;
    background: transparent; /* tidak ada card background */
    display: block;
  }

  .filter-row .form-control,
  .filter-row .form-select {
    min-height: 42px;
    padding: .45rem .6rem;
    font-size: .95rem;
    line-height: 1.2;
  }

  .filter-row .btn {
    min-height: 42px;
    padding: .45rem .7rem;
  }

  /* Input group kalender rapi */
  .input-group .input-group-text {
    background: transparent;
    border-left: 0;
    border-radius: 0 .375rem .375rem 0;
  }
  .input-group .form-control {
    border-right: 0;
    border-radius: .375rem 0 0 .375rem;
  }

  /* Jika layout utama punya padding, atur margin filter agar sejajar */
  .filter-bar .row { margin: 0; }

  @media (max-width: 576px) {
    .filter-row .col-auto { width: 100%; }
    .filter-row .input-group { width: 100%; }
  }

  /* Override jika ada CSS global yang membuat input terlalu besar */
  .filter-row .form-control { font-size: .95rem !important; }
</style>
@endpush

@section('content')
<div class="pagetitle">
  <h1>Dashboard</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item active">Home</li>
    </ol>
  </nav>
</div>

{{-- Filter bar (tanpa card) --}}
<div class="filter-bar">
  <form method="GET" action="{{ route('dashboard') }}">
    <div class="row gx-2 gy-2 align-items-center filter-row">
      <!-- Start Date -->
      <div class="col-12 col-sm-6 col-md-3">
        <label class="form-label visually-hidden" for="start_date">Start</label>
        <div class="input-group">
          <input id="start_date" type="date" name="start_date" class="form-control"
                 value="{{ request('start_date', optional($start)->toDateString()) }}">
          <span class="input-group-text"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
        </div>
      </div>

      <!-- End Date -->
      <div class="col-12 col-sm-6 col-md-3">
        <label class="form-label visually-hidden" for="end_date">End</label>
        <div class="input-group">
          <input id="end_date" type="date" name="end_date" class="form-control"
                 value="{{ request('end_date', optional($end)->toDateString()) }}">
          <span class="input-group-text"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
        </div>
      </div>

      <!-- Status -->
      <div class="col-12 col-sm-6 col-md-2">
        <label class="form-label visually-hidden" for="status">Status</label>
        <select id="status" name="status" class="form-select">
          <option value="">Semua Status</option>
          <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
          <option value="approved" {{ request('status')=='approved' ? 'selected' : '' }}>Approved</option>
          <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
      </div>

      <!-- Search -->
      <div class="col-12 col-sm-6 col-md-3">
        <label class="form-label visually-hidden" for="q">Cari</label>
        <input id="q" type="text" name="q" class="form-control" placeholder="Cari kode / note / type..."
               value="{{ request('q') }}">
      </div>

      <!-- Button -->
      <div class="col-12 col-sm-12 col-md-1 col-auto d-grid">
        <button type="submit" class="btn btn-primary">Filter</button>
      </div>
    </div>
  </form>
</div>

{{-- Summary cards --}}
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card p-3 h-100">
      <div class="small text-muted">Total Requests</div>
      <h3 class="mt-2">{{ number_format($totalRequests ?? 0) }}</h3>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 h-100">
      <div class="small text-muted">Pending</div>
      <h3 class="mt-2">{{ number_format($pending ?? 0) }}</h3>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 h-100">
      <div class="small text-muted">Approved</div>
      <h3 class="mt-2">{{ number_format($approved ?? 0) }}</h3>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 h-100">
      <div class="small text-muted">Rejected</div>
      <h3 class="mt-2">{{ number_format($rejected ?? 0) }}</h3>
    </div>
  </div>
</div>

{{-- Charts + Table --}}
<div class="row">
  <div class="col-lg-6">
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="card-title">Requests per Day</h5>
        <canvas id="requestsLineChart" height="180"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="card-title">Status Breakdown</h5>
        <canvas id="statusDonutChart" height="180"></canvas>
        <div class="mt-3 d-flex justify-content-around">
          <div><span class="badge bg-warning text-dark">Pending</span> <strong>{{ $breakdown['pending'] ?? 0 }}</strong></div>
          <div><span class="badge bg-success">Approved</span> <strong>{{ $breakdown['approved'] ?? 0 }}</strong></div>
          <div><span class="badge bg-danger">Rejected</span> <strong>{{ $breakdown['rejected'] ?? 0 }}</strong></div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Table --}}
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Daftar Request</h5>

    <div class="table-responsive">
      <table id="requestsTable" class="table table-striped table-bordered nowrap" width="100%">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Req Code</th>
            <th>Requester</th>
            <th>Type</th>
            <th class="text-end">Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($requests as $i => $r)
          <tr>
            <td>{{ $requests->firstItem() + $i }}</td>
            <td>{{ $r->req_code ?? '-' }}</td>
            <td>{{ optional($r->requester)->name ?? $r->req_requester_id }}</td>
            <td>{{ optional($r->requestType)->rt_name ?? $r->req_rt_code }}</td>
            <td class="text-end">Rp {{ number_format($r->req_total ?? 0,0,',','.') }}</td>
            <td>
              @if(($r->req_status ?? '') == 'pending')
                <span class="badge bg-warning text-dark">Pending</span>
              @elseif(($r->req_status ?? '') == 'approved')
                <span class="badge bg-success">Approved</span>
              @else
                <span class="badge bg-danger">Rejected</span>
              @endif
            </td>
            <td>{{ optional($r->created_at)->format('Y-m-d H:i') }}</td>
            <td>
              <a href="{{ route('request.show', $r->req_id) }}" class="btn btn-sm btn-info">Detail</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $requests->links() }}
    </div>
  </div>
</div>
@endsection

@push('scripts')
<!-- jQuery + DataTables -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Data dari controller (pastikan controller mengirimkan variabel ini)
    const labels = @json($labels ?? []);
    const counts = @json($countsByDay ?? []);
    const breakdown = @json($breakdown ?? ['pending'=>0,'approved'=>0,'rejected'=>0]);

    // Line Chart - Requests per Day
    const ctxLine = document.getElementById('requestsLineChart').getContext('2d');
    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Requests',
                data: counts,
                fill: true,
                tension: 0.3,
                borderWidth: 2,
                pointRadius: 3,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    // Donut Chart - Breakdown
    const ctxDonut = document.getElementById('statusDonutChart').getContext('2d');
    new Chart(ctxDonut, {
        type: 'doughnut',
        data: {
            labels: ['Pending','Approved','Rejected'],
            datasets: [{
                data: [breakdown.pending ?? 0, breakdown.approved ?? 0, breakdown.rejected ?? 0],
                backgroundColor: ['#ffc107','#198754','#dc3545']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // DataTable - sederhana (tanpa tombol export agar tidak mempengaruhi layout)
    $('#requestsTable').DataTable({
        responsive: true,
        pageLength: 10,
        columnDefs: [{ orderable: false, targets: [0, -1] }],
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
