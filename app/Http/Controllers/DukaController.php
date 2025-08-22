<?php

namespace App\Http\Controllers;

use App\Models\Duka;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;
use App\Imports\DukaImport;
use App\Exports\DukaExport;


class DukaController extends Controller
{

public function index(Request $request)
{
    $sort_by = $request->get('sort_by', 'nomor_arsip'); // default urut nomor arsip
    $order = $request->get('order', 'asc');
    $search = $request->get('search');

    $dukas = Duka::when($search, function($query, $search) {
            $query->where('nomor_arsip', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('uraian', 'like', "%{$search}%");
        })
        ->when($sort_by === 'nomor_arsip', function($query) use ($order) {
            // nomor_arsip diurut numerik
            $query->orderByRaw("CAST(nomor_arsip AS UNSIGNED) {$order}");
        }, function($query) use ($sort_by, $order) {
            // selain nomor_arsip urut biasa
            $query->orderBy($sort_by, $order);
        })
        ->get();

    return view('pages.duka.index', compact('dukas', 'sort_by', 'order', 'search'));
}




public function create()
{
    return view('pages.duka.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'nomor_arsip' => 'required|integer',
        'nomor_surat' => 'nullable|string',
        'tanggal_surat' => 'nullable|date',
        'uraian' => 'nullable|string',
        'dokumen' => 'nullable|url'
    ]);

    // Geser nomor arsip jika sudah ada
    Duka::where('nomor_arsip', '>=', $validated['nomor_arsip'])
        ->increment('nomor_arsip');

    Duka::create($validated);

    return redirect()->route('duka.index')->with('success', 'Data berhasil ditambahkan');
}


public function edit(Duka $duka)
{
    return view('pages.duka.edit', compact('duka'));
}

public function update(Request $request, Duka $duka)
{
    $validated = $request->validate([
        'nomor_arsip' => 'required|integer',
        'nomor_surat' => 'nullable|string',
        'tanggal_surat' => 'nullable|date',
        'uraian' => 'nullable|string',
        'dokumen' => 'nullable|string',
    ]);

    if ($validated['nomor_arsip'] != $duka->nomor_arsip) {
        Duka::where('nomor_arsip', '>=', $validated['nomor_arsip'])
            ->where('id', '!=', $duka->id)
            ->increment('nomor_arsip');
    }

    $duka->update($validated);

    return redirect()->route('duka.index')->with('success', 'Data berhasil diubah');
}


public function destroy(Duka $duka)
{
    $duka->delete();
    return redirect()->route('duka.index')->with('success', 'Data berhasil dihapus');
}

   public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return redirect()->route('duka.index')->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
        }

        // Hapus data terpilih
        Duka::whereIn('id', $ids)->delete();

        // Rapikan ulang nomor arsip
        $this->reorderNomorArsip();

        return redirect()->route('duka.index')->with('success', 'Data terpilih berhasil dihapus dan nomor arsip dirapikan.');
    }

        private function reorderNomorArsip()
    {
        $all = Duka::orderBy('nomor_arsip')->get();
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

    Excel::import(new DukaImport, $request->file('file'));

    return redirect()->route('duka.index')->with('success', 'Import berhasil.');
}

public function export()
{
    return Excel::download(new DukaExport, 'data_duka.xlsx');
}

}