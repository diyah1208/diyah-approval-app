<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RequestModel;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DashboardController extends Controller
{
    public function index(Request $req)
    {
        $defaultEnd = Carbon::today();
        $defaultStart = Carbon::today()->subDays(6);

        $start = $req->filled('start_date') ? Carbon::parse($req->start_date)->startOfDay() : $defaultStart->startOfDay();
        $end   = $req->filled('end_date') ? Carbon::parse($req->end_date)->endOfDay() : $defaultEnd->endOfDay();

        // ringkasan keseluruhan
        $totalRequests = RequestModel::count();
        $pending = RequestModel::where('req_status','pending')->count();
        $approved = RequestModel::where('req_status','approved')->count();
        $rejected = RequestModel::where('req_status','rejected')->count();

        // breakdown & chart berdasarkan range
        $breakdownRows = RequestModel::select('req_status', DB::raw('count(*) as total'))
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('req_status')
            ->get()
            ->pluck('total','req_status')
            ->toArray();

        $breakdown = array_merge(['pending'=>0,'approved'=>0,'rejected'=>0], $breakdownRows);

        // labels & counts per day
        $labels = [];
        $countsByDay = [];
        $period = CarbonPeriod::create($start->toDateString(), $end->toDateString());
        foreach ($period as $date) {
            $labels[] = $date->format('Y-m-d');
            $countsByDay[] = RequestModel::whereDate('created_at', $date)->count();
        }

        // query untuk tabel dengan filter tanggal + status + q
        $query = RequestModel::query()->orderBy('created_at','desc');
        $query->whereBetween('created_at', [$start, $end]);

        if ($req->filled('status') && in_array($req->status, ['pending','approved','rejected'])) {
            $query->where('req_status', $req->status);
        }

        if ($req->filled('q')) {
            $q = $req->q;
            $query->where(function($qry) use ($q) {
                $qry->where('req_id','like',"%{$q}%")
                    ->orWhere('req_code','like', "%{$q}%")
                    ->orWhere('req_note','like', "%{$q}%")
                    ->orWhere('req_rt_code','like', "%{$q}%");
                    // jika ada relasi requester dengan nama, tambahkan kondisi relasi di controller/view
            });
        }

        // eager load requester and requestType if relations exist
        $requests = $query->with(['requester','requestType'])->paginate(20)->withQueryString();

        return view('dashboard', compact(
            'totalRequests','pending','approved','rejected',
            'labels','countsByDay','breakdown','requests','start','end'
        ));
    }

    public function export(Request $req)
    {
        $start = $req->filled('start_date') ? Carbon::parse($req->start_date)->startOfDay() : Carbon::today()->subDays(6)->startOfDay();
        $end   = $req->filled('end_date') ? Carbon::parse($req->end_date)->endOfDay() : Carbon::today()->endOfDay();

        $query = RequestModel::query()->orderBy('created_at','desc');
        $query->whereBetween('created_at', [$start, $end]);

        if ($req->filled('status') && in_array($req->status, ['pending','approved','rejected'])) {
            $query->where('req_status', $req->status);
        }

        if ($req->filled('q')) {
            $q = $req->q;
            $query->where(function($qry) use ($q) {
                $qry->where('req_id','like',"%{$q}%")
                    ->orWhere('req_code','like', "%{$q}%")
                    ->orWhere('req_note','like', "%{$q}%")
                    ->orWhere('req_rt_code','like', "%{$q}%");
            });
        }

        $rows = $query->with(['requester','requestType'])->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // header
        $sheet->fromArray([[
            'Req ID','Req Code','Requester','Request Type','Status',
            'Total','Created At','Updated At','Note'
        ]], null, 'A1');

        $rowNum = 2;
        foreach ($rows as $r) {
            // requester name if relation exists, otherwise fallback to req_requester_id
            $requesterName = method_exists($r,'requester') && $r->relationLoaded('requester') && $r->requester
                ? ($r->requester->name ?? $r->req_requester_id)
                : ($r->req_requester_id ?? '');

            $requestType = method_exists($r,'requestType') && $r->relationLoaded('requestType') && $r->requestType
                ? ($r->requestType->rt_name ?? $r->req_rt_code)
                : ($r->req_rt_code ?? '');

            $sheet->setCellValue('A'.$rowNum, $r->req_id);
            $sheet->setCellValue('B'.$rowNum, $r->req_code ?? '');
            $sheet->setCellValue('C'.$rowNum, $requesterName);
            $sheet->setCellValue('D'.$rowNum, $requestType);
            $sheet->setCellValue('E'.$rowNum, ucfirst($r->req_status));
            $sheet->setCellValue('F'.$rowNum, $r->req_total);
            $sheet->setCellValue('G'.$rowNum, $r->created_at ? $r->created_at->format('Y-m-d H:i:s') : '');
            $sheet->setCellValue('H'.$rowNum, $r->updated_at ? $r->updated_at->format('Y-m-d H:i:s') : '');
            $sheet->setCellValue('I'.$rowNum, $r->req_note ?? '');
            $rowNum++;
        }

        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $fileName = 'requests_export_'. now()->format('Ymd_His') .'.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. $fileName .'"');
        $writer->save('php://output');
        exit;
    }
}
