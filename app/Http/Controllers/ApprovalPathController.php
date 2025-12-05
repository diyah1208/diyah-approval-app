<?php

namespace App\Http\Controllers;

use App\Models\ApprovalPath;
use App\Models\RequestType;
use Illuminate\Http\Request;

class ApprovalPathController extends Controller
{
    public function index()
    {
        $items = ApprovalPath::with('requestType')->orderBy('ap_rt_code')->orderBy('ap_step')->paginate(15);
        return view('approval_paths.index', compact('items'));
    }

    public function create()
    {
        $requestTypes = RequestType::orderBy('rt_name')->get();
        return view('approval_paths.create', compact('requestTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ap_rt_code' => ['required','string','exists:tb_request_types,rt_code'],
            'ap_step' => ['required','integer','min:1'],
            'ap_role' => ['required','string','max:100'],
        ]);

        ApprovalPath::create($data);

        return redirect()->route('approval-paths.index')->with('success', 'Approval Path ditambahkan.');
    }

    public function edit(ApprovalPath $approvalPath)
    {
        $requestTypes = RequestType::orderBy('rt_name')->get();
        return view('approval_paths.edit', ['item' => $approvalPath, 'requestTypes' => $requestTypes]);
    }

    public function update(Request $request, ApprovalPath $approvalPath)
    {
        $data = $request->validate([
            'ap_rt_code' => ['required','string','exists:tb_request_types,rt_code'],
            'ap_step' => ['required','integer','min:1'],
            'ap_role' => ['required','string','max:100'],
        ]);

        $approvalPath->update($data);

        return redirect()->route('approval-paths.index')->with('success', 'Approval Path diperbarui.');
    }

    public function destroy(ApprovalPath $approvalPath)
    {
        $approvalPath->delete();
        return redirect()->route('approval-paths.index')->with('success', 'Approval Path dihapus.');
    }
}
