<?php

namespace App\Http\Controllers;

use App\Models\Mou;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MouImport;
use App\Exports\MouExport;

class MouController extends Controller
{
    public function index(Request $request)
    {
        $sort_by = $request->get('sort_by', 'nomor_arsip'); // default urut nomor arsip
        $order = $request->get('order', 'asc');
        $search = $request->get('search');

        $mous = Mou::when($search, function($query, $search) {
                $query->where('nomor_arsip', 'like', "%{$search}%")
                      ->orWhere('nama_dokumen', 'like', "%{$search}%")
                      ->orWhere('jenis', 'like', "%{$search}%")
                      ->orWhere('pic', 'like', "%{$search}%");
            })
            ->when($sort_by === 'nomor_arsip', function($query) use ($order) {
                $query->orderByRaw("CAST(nomor_arsip AS UNSIGNED) {$order}");
            }, function($query) use ($sort_by, $order) {
                $query->orderBy($sort_by, $order);
            })
            ->get();

        return view('pages.mou.index', compact('mous', 'sort_by', 'order', 'search'));
    }

    public function create()
    {
        return view('pages.mou.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_arsip' => 'required|integer',
            'tanggal_dokumen' => 'nullable|date',
            'nama_dokumen' => 'required|string',
            'jenis' => 'nullable|string',
            'dokumen' => 'nullable|url',
            'pic' => 'nullable|string',
        ]);

        // Geser nomor arsip jika sudah ada
        Mou::where('nomor_arsip', '>=', $validated['nomor_arsip'])
            ->increment('nomor_arsip');

        Mou::create($validated);

        return redirect()->route('mou.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Mou $mou)
    {
        return view('pages.mou.edit', compact('mou'));
    }

    public function update(Request $request, Mou $mou)
    {
        $validated = $request->validate([
            'nomor_arsip' => 'required|integer',
            'tanggal_dokumen' => 'nullable|date',
            'nama_dokumen' => 'required|string',
            'jenis' => 'nullable|string',
            'dokumen' => 'nullable|string',
            'pic' => 'nullable|string',
        ]);

        if ($validated['nomor_arsip'] != $mou->nomor_arsip) {
            Mou::where('nomor_arsip', '>=', $validated['nomor_arsip'])
                ->where('id', '!=', $mou->id)
                ->increment('nomor_arsip');
        }

        $mou->update($validated);

        return redirect()->route('mou.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Mou $mou)
    {
        $mou->delete();
        return redirect()->route('mou.index')->with('success', 'Data berhasil dihapus');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return redirect()->route('mou.index')->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
        }

        Mou::whereIn('id', $ids)->delete();

        $this->reorderNomorArsip();

        return redirect()->route('mou.index')->with('success', 'Data terpilih berhasil dihapus dan nomor arsip dirapikan.');
    }

    private function reorderNomorArsip()
    {
        $all = Mou::orderBy('nomor_arsip')->get();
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

        Excel::import(new MouImport, $request->file('file'));

        return redirect()->route('mou.index')->with('success', 'Import berhasil.');
    }

    public function export()
    {
        return Excel::download(new MouExport, 'data_mou.xlsx');
    }
}
