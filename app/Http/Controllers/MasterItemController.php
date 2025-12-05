<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Str;

class MasterItemController extends Controller
{
    public function index()
    {
        $items = MasterItem::orderBy('mi_id', 'desc')->get();
        return view('masteritem.index', compact('items'));
    }

    public function create()
    {
        $lastItem = MasterItem::orderBy('mi_id','desc')->first();
        if ($lastItem && preg_match('/MI-(\d+)/', $lastItem->mi_kode_barang, $m)) {
            $lastNum = (int)$m[1];
            $nextCode = 'MI-' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextCode = 'MI-001';
        }
        return view('masteritem.create', compact('nextCode'));
    }

    public function store(Request $request)
    {
        // Generate kode di server (lebih aman)
        $lastItem = MasterItem::orderBy('mi_id','desc')->first();
        if ($lastItem && preg_match('/MI-(\d+)/', $lastItem->mi_kode_barang, $m)) {
            $lastNum = (int)$m[1];
            $nextCode = 'MI-' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextCode = 'MI-001';
        }

        // Validasi input (tidak menerima mi_kode_barang dari client)
        $data = $request->validate([
            'mi_nama_barang' => 'required|string|max:191',
            'mi_qty' => 'required|integer|min:0',
            'mi_harga' => 'required|numeric|min:0',
        ]);

        $data['mi_kode_barang'] = $nextCode;

        MasterItem::create($data);

        return redirect()->route('masteritem.index')->with('success', 'Item berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = MasterItem::findOrFail($id);
        return view('masteritem.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = MasterItem::findOrFail($id);

        $data = $request->validate([
            // kode tetap readonly, tapi validasi memastikan unik kecuali dirinya sendiri
            'mi_kode_barang' => 'required|string|unique:tb_master_items,mi_kode_barang,' . $item->mi_id . ',mi_id',
            'mi_nama_barang' => 'required|string|max:191',
            'mi_qty' => 'required|integer|min:0',
            'mi_harga' => 'required|numeric|min:0',
        ]);

        $item->update($data);

        return redirect()->route('masteritem.index')->with('success', 'Item berhasil diupdate.');
    }

    public function destroy($id)
    {
        MasterItem::destroy($id);
        return back()->with('success', 'Item berhasil dihapus.');
    }

    // IMPORT & TEMPLATE tetap seperti sebelumnya...
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls|max:5120']);
        try {
            $spreadsheet = IOFactory::load($request->file('file')->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            $header = $rows[1] ?? null;
            if (! $header
                || trim(strtolower($header['A'] ?? '')) !== 'mi_kode_barang'
                || trim(strtolower($header['B'] ?? '')) !== 'mi_nama_barang'
                || trim(strtolower($header['C'] ?? '')) !== 'mi_qty'
                || trim(strtolower($header['D'] ?? '')) !== 'mi_harga'
            ) {
                return back()->withErrors(['msg'=>'Format header salah!']);
            }

            for ($i = 2; $i <= count($rows); $i++) {
                $row = $rows[$i];
                if (!isset($row['A']) || trim($row['A']) === '') continue;

                $data = [
                    'mi_kode_barang' => trim($row['A']),
                    'mi_nama_barang' => trim($row['B']),
                    'mi_qty' => trim($row['C']),
                    'mi_harga' => trim($row['D']),
                ];

                $validator = Validator::make($data, [
                    'mi_kode_barang' => 'required|unique:tb_master_items,mi_kode_barang',
                    'mi_nama_barang' => 'required',
                    'mi_qty' => 'required|integer|min:0',
                    'mi_harga' => 'required|numeric|min:0',
                ]);

                if ($validator->fails()) {
                    return back()->withErrors(['msg'=>"Error pada baris {$i}: ".$validator->errors()->first()]);
                }

                MasterItem::create($data);
            }

            return back()->with('success','Import berhasil!');
        } catch (\Exception $e) {
            return back()->withErrors(['msg'=>$e->getMessage()]);
        }
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1','mi_kode_barang');
        $sheet->setCellValue('B1','mi_nama_barang');
        $sheet->setCellValue('C1','mi_qty');
        $sheet->setCellValue('D1','mi_harga');
        $sheet->setCellValue('A2','MI-001');
        $sheet->setCellValue('B2','Laptop Lenovo');
        $sheet->setCellValue('C2',10);
        $sheet->setCellValue('D2',8500000);

        $fileName = 'template_master_item.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        $writer = new Xlsx($spreadsheet);
        $writer->save("php://output");
        exit;
    }
}
