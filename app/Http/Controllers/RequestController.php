<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;    
use Illuminate\Support\Facades\Auth;  

use App\Models\RequestModel;
use App\Models\RequestType;
use App\Models\MasterItem;
use App\Models\RequestItem;
use App\Models\ApprovalPath;
use App\Models\Approval;


class RequestController extends Controller
{
    //getAll
    public function index()
    {
        $requests = RequestModel::with('requestType', 'requester')
            ->orderBy('req_id', 'desc')
            ->get();

        return view('request.index', compact('requests'));
    }
    //buka form input
    public function create()
    {
        $types = RequestType::all();
        $masters = MasterItem::all(); // ambil master items
        return view('request.create', compact('types','masters'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'req_rt_code' => 'required',
            'items.*.ritem_qty' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        try {

            // Generate kode request
            $kode = 'REQ-' . date('Ymd') . '-' . str_pad(RequestModel::count() + 1, 3, '0', STR_PAD_LEFT);

            // INSERT HEADER
            $req = RequestModel::create([
                'req_code'          => $kode,
                'req_requester_id'  => Auth::id(),
                'req_rt_code'       => $r->req_rt_code,
                'req_note'          => $r->req_note ?? null,
                'req_total'         => 0,
                'req_status'        => 'pending'
            ]);

            $total = 0;

            // INSERT DETAIL ITEMS
            foreach ($r->items as $it) {

                $price = $it['ritem_price'] ?? 0;
                $qty   = $it['ritem_qty'];
                $sub   = $price * $qty;

                RequestItem::create([
                    'ritem_req_id'          => $req->req_id,
                    'ritem_master_item_id'  => $it['ritem_master_item_id'] ?? null,
                    'ritem_description'     => $it['ritem_description'] ?? null,
                    'ritem_qty'             => $qty,
                    'ritem_price'           => $price,
                    'ritem_subtotal'        => $sub
                ]);

                $total += $sub;
            }

            // Update total di header
            $req->update(['req_total' => $total]);

            // GENERATE APPROVAL STEPS
            $paths = ApprovalPath::where('ap_rt_code', $r->req_rt_code)
                ->orderBy('ap_step')
                ->get();

            foreach ($paths as $p) {
                Approval::create([
                    'appr_req_id'        => $req->req_id,
                    'appr_level'         => $p->ap_step,
                    'appr_role'          => $p->ap_role,
                    'appr_status'        => 'pending'
                ]);
            }

            DB::commit();
            return redirect()->route('request.index')->with('success', 'Request berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['msg' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $req = RequestModel::with(['items', 'approvals', 'requester', 'requestType'])
            ->where('req_id', $id)
            ->firstOrFail();

        return view('request.show', compact('req'));
    }


    public function approve(Request $r, $id)
    {
        $user = Auth::user();

        DB::beginTransaction();
        try {
            $appr = Approval::where('appr_req_id', $id)
                ->where('appr_role', $user->role)
                ->where('appr_status', 'pending')
                ->orderBy('appr_level')
                ->first();

            if (!$appr) {
                return back()->withErrors(['msg' => 'Tidak ada approval yang dapat Anda proses.']);
            }

            // update approval using DB column names
            $appr->update([
                'appr_status' => 'approved',
                'appr_approver_id' => $user->id,
                'appr_acted_at' => now(),        // gunakan appr_acted_at
                // 'appr_comment' => null,       // optional
            ]);

            $nextPending = Approval::where('appr_req_id', $id)
                ->where('appr_status', 'pending')
                ->exists();

            $req = RequestModel::findOrFail($id);
            if (!$nextPending) {
                $req->update(['req_status' => 'approved']);
            } else {
                $req->update(['req_status' => 'pending']);
            }

            DB::commit();
            return redirect()->route('request.show', $id)->with('success', 'Berhasil approve permintaan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['msg' => $e->getMessage()]);
        }
    }

    public function reject(Request $r, $id)
    {
        $user = Auth::user();
        $reason = $r->input('reason') ?? null;

        DB::beginTransaction();
        try {
            $appr = Approval::where('appr_req_id', $id)
                ->where('appr_role', $user->role)
                ->where('appr_status', 'pending')
                ->orderBy('appr_level')
                ->first();

            if (!$appr) {
                return back()->withErrors(['msg' => 'Tidak ada approval yang dapat Anda proses.']);
            }

            $appr->update([
                'appr_status' => 'rejected',
                'appr_approver_id' => $user->id,
                'appr_acted_at' => now(),        
                'appr_comment' => $reason,        
            ]);

            Approval::where('appr_req_id', $id)
                ->where('appr_status', 'pending')
                ->update(['appr_status' => 'rejected']);

            $req = RequestModel::findOrFail($id);
            $req->update(['req_status' => 'rejected']);

            DB::commit();
            return redirect()->route('request.show', $id)->with('success', 'Permintaan telah ditolak.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['msg' => $e->getMessage()]);
        }
    }
}


