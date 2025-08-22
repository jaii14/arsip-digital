<?php

namespace App\Http\Controllers;

use App\Models\Mutasi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MutasiImport;
use App\Exports\MutasiExport;

class MutasiController extends Controller
{
    public function index(Request $request)
    {
        $sort_by = $request->get('sort_by', 'nomor_arsip'); 
        $order = $request->get('order', 'asc');
        $search = $request->get('search');

        $mutasis = Mutasi::when($search, function($query, $search) {
                $query->where('nomor_arsip', 'like', "%{$search}%")
                      ->orWhere('nomor_surat', 'like', "%{$search}%")
                      ->orWhere('nama', 'like', "%{$search}%")
                      ->orWhere('nik', 'like', "%{$search}%")
                      ->orWhere('jabatan', 'like', "%{$search}%");
            })
            ->when($sort_by === 'nomor_arsip', function($query) use ($order) {
                $query->orderByRaw("CAST(nomor_arsip AS UNSIGNED) {$order}");
            }, function($query) use ($sort_by, $order) {
                $query->orderBy($sort_by, $order);
            })
            ->get();

        return view('pages.mutasi.index', compact('mutasis', 'sort_by', 'order', 'search'));
    }

    public function create()
    {
        return view('pages.mutasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_arsip'      => 'required|integer',
            'nomor_surat'      => 'nullable|string',
            'tanggal_surat'    => 'nullable|date',
            'nama'             => 'nullable|string',
            'nik'              => 'nullable|string',
            'jabatan'          => 'nullable|string',
            'level'            => 'nullable|string',
            'unit_kerja_lama'  => 'nullable|string',
            'unit_kerja_baru'  => 'nullable|string',
            'tmt'              => 'nullable|date',
            'dokumen'          => 'nullable|url',
            'pic'              => 'nullable|string',
        ]);

        Mutasi::where('nomor_arsip', '>=', $validated['nomor_arsip'])
            ->increment('nomor_arsip');

        Mutasi::create($validated);

        return redirect()->route('mutasi.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Mutasi $mutasi)
    {
        return view('pages.mutasi.edit', compact('mutasi'));
    }

    public function update(Request $request, Mutasi $mutasi)
    {
        $validated = $request->validate([
            'nomor_arsip'      => 'required|integer',
            'nomor_surat'      => 'nullable|string',
            'tanggal_surat'    => 'nullable|date',
            'nama'             => 'nullable|string',
            'nik'              => 'nullable|string',
            'jabatan'          => 'nullable|string',
            'level'            => 'nullable|string',
            'unit_kerja_lama'  => 'nullable|string',
            'unit_kerja_baru'  => 'nullable|string',
            'tmt'              => 'nullable|date',
            'dokumen'          => 'nullable|string',
            'pic'              => 'nullable|string',
        ]);

        if ($validated['nomor_arsip'] != $mutasi->nomor_arsip) {
            Mutasi::where('nomor_arsip', '>=', $validated['nomor_arsip'])
                ->where('id', '!=', $mutasi->id)
                ->increment('nomor_arsip');
        }

        $mutasi->update($validated);

        return redirect()->route('mutasi.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Mutasi $mutasi)
    {
        $mutasi->delete();
        return redirect()->route('mutasi.index')->with('success', 'Data berhasil dihapus');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return redirect()->route('mutasi.index')->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
        }

        Mutasi::whereIn('id', $ids)->delete();

        $this->reorderNomorArsip();

        return redirect()->route('mutasi.index')->with('success', 'Data terpilih berhasil dihapus dan nomor arsip dirapikan.');
    }

    private function reorderNomorArsip()
    {
        $all = Mutasi::orderBy('nomor_arsip')->get();
        $num = 1;
        foreach ($all as $item) {
            $item->nomor_arsip = $num++;
            $item->save();
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,xls',
        ]);

        Excel::import(new MutasiImport, $request->file('file'));

        return redirect()->route('mutasi.index')->with('success', 'Import berhasil.');
    }

    public function export()
    {
        return Excel::download(new MutasiExport, 'data_mutasi.xlsx');
    }
}
