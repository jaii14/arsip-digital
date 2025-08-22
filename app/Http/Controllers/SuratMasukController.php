<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SuratMasukImport;
use App\Exports\SuratMasukExport;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $sort_by = $request->get('sort_by', 'nomor_arsip'); 
        $order = $request->get('order', 'asc');
        $search = $request->get('search');

        $suratmasuks = SuratMasuk::when($search, function($query, $search) {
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

        return view('pages.suratmasuk.index', compact('suratmasuks', 'sort_by', 'order', 'search'));
    }

    public function create()
    {
        return view('pages.suratmasuk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_arsip'     => 'required|integer',
            'nomor_surat'     => 'nullable|string',
            'tanggal_surat'   => 'nullable|date',
            'perihal'         => 'nullable|string',
            'dari'            => 'nullable|string',
            'tujuan'          => 'nullable|string',
            'dokumen'         => 'nullable|string',
            'klasifikasi'     => 'nullable|string',
            'pic'             => 'nullable|string',
        ]);

        SuratMasuk::where('nomor_arsip', '>=', $validated['nomor_arsip'])
            ->increment('nomor_arsip');

        SuratMasuk::create($validated);

        return redirect()->route('suratmasuk.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(SuratMasuk $suratmasuk)
    {
        return view('pages.suratmasuk.edit', compact('suratmasuk'));
    }

    public function update(Request $request, SuratMasuk $suratmasuk)
    {
        $validated = $request->validate([
            'nomor_arsip'     => 'required|integer',
            'nomor_surat'     => 'nullable|string',
            'tanggal_surat'   => 'nullable|date',
            'perihal'         => 'nullable|string',
            'dari'            => 'nullable|string',
            'tujuan'          => 'nullable|string',
            'dokumen'         => 'nullable|string',
            'klasifikasi'     => 'nullable|string',
            'pic'             => 'nullable|string',
        ]);

        if ($validated['nomor_arsip'] != $suratmasuk->nomor_arsip) {
            SuratMasuk::where('nomor_arsip', '>=', $validated['nomor_arsip'])
                ->where('id', '!=', $suratmasuk->id)
                ->increment('nomor_arsip');
        }

        $suratmasuk->update($validated);

        return redirect()->route('suratmasuk.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy(SuratMasuk $suratmasuk)
    {
        $suratmasuk->delete();
        return redirect()->route('suratmasuk.index')->with('success', 'Data berhasil dihapus');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return redirect()->route('suratmasuk.index')->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
        }

        SuratMasuk::whereIn('id', $ids)->delete();

        $this->reorderNomorArsip();

        return redirect()->route('suratmasuk.index')->with('success', 'Data terpilih berhasil dihapus dan nomor arsip dirapikan.');
    }

    private function reorderNomorArsip()
    {
        $all = SuratMasuk::orderBy('nomor_arsip')->get();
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

        Excel::import(new SuratMasukImport, $request->file('file'));

        return redirect()->route('suratmasuk.index')->with('success', 'Import berhasil.');
    }

    public function export()
    {
        return Excel::download(new SuratMasukExport, 'data_suratmasuk.xlsx');
    }
}
