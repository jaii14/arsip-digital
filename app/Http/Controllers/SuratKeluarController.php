<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SuratKeluarImport;
use App\Exports\SuratKeluarExport;

class SuratKeluarController extends Controller
{
    public function index(Request $request)
    {
        $sort_by = $request->get('sort_by', 'nomor_arsip'); // default urut nomor arsip
        $order = $request->get('order', 'asc');
        $search = $request->get('search');

        $suratkeluars = SuratKeluar::when($search, function($query, $search) {
                $query->where('nomor_arsip', 'like', "%{$search}%")
                      ->orWhere('nomor_surat', 'like', "%{$search}%")
                      ->orWhere('perihal', 'like', "%{$search}%")
                      ->orWhere('dari', 'like', "%{$search}%")
                      ->orWhere('tujuan', 'like', "%{$search}%");
            })
            ->when($sort_by === 'nomor_arsip', function($query) use ($order) {
                $query->orderByRaw("CAST(nomor_arsip AS UNSIGNED) {$order}");
            }, function($query) use ($sort_by, $order) {
                $query->orderBy($sort_by, $order);
            })
            ->get();

        return view('pages.suratkeluar.index', compact('suratkeluars', 'sort_by', 'order', 'search'));
    }

    public function create()
    {
        return view('pages.suratkeluar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_arsip' => 'required|integer',
            'nomor_surat' => 'nullable|string',
            'tanggal_surat' => 'nullable|date',
            'perihal' => 'nullable|string',
            'dari' => 'nullable|string',
            'tujuan' => 'nullable|string',
            'dokumen' => 'nullable|string',
            'klasifikasi' => 'nullable|string',
            'pic' => 'nullable|string'
        ]);

        // Geser nomor arsip jika sudah ada
        SuratKeluar::where('nomor_arsip', '>=', $validated['nomor_arsip'])
            ->increment('nomor_arsip');

        SuratKeluar::create($validated);

        return redirect()->route('suratkeluar.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(SuratKeluar $suratkeluar)
    {
        return view('pages.suratkeluar.edit', compact('suratkeluar'));
    }

    public function update(Request $request, SuratKeluar $suratkeluar)
    {
        $validated = $request->validate([
            'nomor_arsip' => 'required|integer',
            'nomor_surat' => 'nullable|string',
            'tanggal_surat' => 'nullable|date',
            'perihal' => 'nullable|string',
            'dari' => 'nullable|string',
            'tujuan' => 'nullable|string',
            'dokumen' => 'nullable|string',
            'klasifikasi' => 'nullable|string',
            'pic' => 'nullable|string'
        ]);

        if ($validated['nomor_arsip'] != $suratkeluar->nomor_arsip) {
            SuratKeluar::where('nomor_arsip', '>=', $validated['nomor_arsip'])
                ->where('id', '!=', $suratkeluar->id)
                ->increment('nomor_arsip');
        }

        $suratkeluar->update($validated);

        return redirect()->route('suratkeluar.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy(SuratKeluar $suratkeluar)
    {
        $suratkeluar->delete();
        return redirect()->route('suratkeluar.index')->with('success', 'Data berhasil dihapus');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return redirect()->route('suratkeluar.index')->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
        }

        SuratKeluar::whereIn('id', $ids)->delete();
        $this->reorderNomorArsip();

        return redirect()->route('suratkeluar.index')->with('success', 'Data terpilih berhasil dihapus dan nomor arsip dirapikan.');
    }

    private function reorderNomorArsip()
    {
        $all = SuratKeluar::orderBy('nomor_arsip')->get();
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

        Excel::import(new SuratKeluarImport, $request->file('file'));

        return redirect()->route('suratkeluar.index')->with('success', 'Import berhasil.');
    }

    public function export()
    {
        return Excel::download(new SuratKeluarExport, 'data_suratkeluar.xlsx');
    }
}
