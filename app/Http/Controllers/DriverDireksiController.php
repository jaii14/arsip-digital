<?php

namespace App\Http\Controllers;

use App\Models\DriverDireksi;
use Illuminate\Http\Request;
use App\Exports\DriverDireksiExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DriverDireksiImport;

class DriverDireksiController extends Controller
{
 public function index(Request $request)
{
    $search = $request->input('search');
    $sort_by = $request->input('sort_by', 'no_arsip');
    $order = $request->input('order', 'asc');

    $query = DriverDireksi::query();

    if ($search) {
        $query->where('no_arsip', 'like', "%$search%")
              ->orWhere('no_referensi_pd_sap', 'like', "%$search%")
              ->orWhere('jenis_dokumen', 'like', "%$search%");
    }

    $driverdireksis = $query
    ->orderByRaw('CAST(no_arsip AS UNSIGNED) ' . $order)
    ->paginate(10);



    return view('pages.driverdireksi.index', compact('driverdireksis', 'search', 'sort_by', 'order'));
}


    public function create()
    {
        return view('pages.driverdireksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_arsip' => 'required',
            'tanggal_pembuatan' => 'required|date',
            'jenis_dokumen' => 'required',
            'no_referensi_pd_sap' => 'nullable|string',
            'nilai' => 'nullable|numeric',
            'keterangan_pembayaran' => 'nullable|string',
            'dokumen' => 'nullable|url',
            'disetujui' => 'nullable|string',
            'pencairan' => 'nullable|string',
            'ket' => 'nullable|string',
        ]);

        DriverDireksi::create($request->all());
        return redirect()->route('driverdireksi.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(DriverDireksi $driverdireksi)
    {
        return view('pages.driverdireksi.edit', compact('driverdireksi'));
    }

    public function update(Request $request, DriverDireksi $driverdireksi)
    {
        $request->validate([
            'no_arsip' => 'required',
            'tanggal_pembuatan' => 'required|date',
            'jenis_dokumen' => 'required',
            'no_referensi_pd_sap' => 'nullable|string',
            'nilai' => 'nullable|numeric',
            'keterangan_pembayaran' => 'nullable|string',
            'dokumen' => 'nullable|url',
            'pencairan' => 'nullable|string',
            'ket' => 'nullable|string',
        ]);

        $driverdireksi->update($request->all());
        return redirect()->route('driverdireksi.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(DriverDireksi $driverdireksi)
    {
        $driverdireksi->delete();
        return redirect()->route('driverdireksi.index')->with('success', 'Data berhasil dihapus');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');
        if ($ids) {
            DriverDireksi::whereIn('id', $ids)->delete();
        }
        return redirect()->route('driverdireksi.index')->with('success', 'Data terpilih berhasil dihapus');
    }

    public function export()
{
    return Excel::download(new DriverDireksiExport, 'driver_direksis.xlsx');
}

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls'
    ]);

    Excel::import(new DriverDireksiImport, $request->file('file'));

    return redirect()->route('driverdireksi.index')->with('success', 'Data berhasil diimport!');
}
}

