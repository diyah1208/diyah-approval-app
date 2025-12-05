<?php

namespace App\Http\Controllers;

use App\Models\RequestType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class RequestTypeController extends Controller
{
    /**
     * Tampilkan list request types.
     */
    public function index()
    {
        $items = RequestType::with('approvalPaths')->orderBy('rt_id', 'desc')->get();
        return view('request_types.index', compact('items'));
    }

    /**
     * Tampilkan form create.
     */
    public function create()
    {
        return view('request_types.create');
    }

    /**
     * Simpan request type baru.
     * Tried to be resilient against rt_code race conditions.
     */
    public function store(Request $request)
    {
        // validate without unique rule (we'll handle uniqueness when saving)
        $data = $request->validate([
            'rt_code' => ['required','string','max:50'],
            'rt_name' => ['required','string','max:255'],
            'rt_desc' => ['nullable','string'],
            'approval_paths' => ['nullable','array'],
            'approval_paths.*.ap_step' => ['required_with:approval_paths','integer','min:1'],
            'approval_paths.*.ap_role' => ['required_with:approval_paths','string','max:100'],
        ]);

        // If rt_code is empty (shouldn't be), generate one
        if (empty($data['rt_code'])) {
            $data['rt_code'] = $this->generateNextCode();
        }

        // Try to create, handle unique constraint collisions by regenerating code and retrying a few times
        $tries = 0;
        $maxTries = 5;
        $created = null;

        while ($tries < $maxTries) {
            try {
                DB::beginTransaction();

                // create request type
                $created = RequestType::create([
                    'rt_code' => $data['rt_code'],
                    'rt_name' => $data['rt_name'],
                    'rt_desc' => $data['rt_desc'] ?? null,
                ]);

                // optional: if approval paths present, create them
                if (!empty($data['approval_paths']) && is_array($data['approval_paths'])) {
                    foreach ($data['approval_paths'] as $ap) {
                        \App\Models\ApprovalPath::create([
                            'ap_rt_code' => $created->rt_code,
                            'ap_step' => $ap['ap_step'],
                            'ap_role' => $ap['ap_role'],
                        ]);
                    }
                }

                DB::commit();
                break; // success
            } catch (QueryException $ex) {
                DB::rollBack();
                // if duplicate key on rt_code, generate a new code and retry
                $msg = $ex->getMessage();
                if (stripos($msg, 'duplicate') !== false || stripos($msg, 'unique') !== false) {
                    // regenerate code and retry
                    $data['rt_code'] = $this->generateNextCode();
                    $tries++;
                    continue;
                }

                // unknown DB error -> rethrow
                throw $ex;
            }
        }

        if (!$created) {
            return redirect()->back()->withInput()->withErrors(['rt_code' => 'Gagal membuat Request Type (kode conflict). Coba lagi.']);
        }

        return redirect()->route('request-types.index')->with('success', 'Request Type dibuat.');
    }

    /**
     * Form edit (plus load approval paths).
     */
    public function edit(RequestType $requestType)
    {
        $requestType->load('approvalPaths');
        return view('request_types.edit', ['item' => $requestType]);
    }

    /**
     * Update request type.
     */
    public function update(Request $request, RequestType $requestType)
    {
        $data = $request->validate([
            'rt_code' => [
                'required','string','max:50',
                Rule::unique('tb_request_types','rt_code')->ignore($requestType->rt_id, 'rt_id')
            ],
            'rt_name' => ['required','string','max:255'],
            'rt_desc' => ['nullable','string'],
        ]);

        $oldCode = $requestType->rt_code;
        $newCode = $data['rt_code'];

        $requestType->update($data);

        if ($oldCode !== $newCode) {
            \App\Models\ApprovalPath::where('ap_rt_code', $oldCode)->update(['ap_rt_code' => $newCode]);
        }

        return redirect()->route('request-types.index')->with('success', 'Request Type diperbarui.');
    }

    /**
     * Hapus request type.
     */
    public function destroy(RequestType $requestType)
    {
        $requestType->delete();
        return redirect()->route('request-types.index')->with('success', 'Request Type dihapus.');
    }

    /**
     * Endpoint untuk mengembalikan next code (JSON).
     */
    public function nextCode()
    {
        $next = $this->generateNextCode();
        return response()->json(['next' => $next]);
    }

    /**
     * Helper: generate next code based on last rt_code.
     * Examples:
     *  - RT001 -> RT002
     *  - REQ009 -> REQ010
     *  - CODE -> CODE001
     */
    private function generateNextCode()
    {
        $last = RequestType::orderBy('rt_id', 'desc')->first();

        if (!$last || empty($last->rt_code)) {
            return 'RT001';
        }

        $code = $last->rt_code;

        if (preg_match('/(\d+)$/', $code, $m)) {
            $digits = $m[1];
            $num = (int)$digits + 1;
            $numStr = str_pad($num, strlen($digits), '0', STR_PAD_LEFT);
            return preg_replace('/(\d+)$/', $numStr, $code);
        }

        // no trailing digits -> append 001
        return $code . '001';
    }
}
