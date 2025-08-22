<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Smm;
use App\Models\Ski;
use App\Models\Orr;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SmmImport;
use App\Imports\SkiImport;
use App\Imports\OrrImport;
use App\Exports\SmmExport;
use App\Exports\SkiExport;
use App\Exports\OrrExport;

class SmmSkiOrrController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'smm'); // default tampil smm
        $search = $request->get('search');

        if ($jenis === 'smm') {
            $data = Smm::when($search, function($q, $search) {
                $q->where('nomor_arsip', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%")
                  ->orWhere('judul_dokumen', 'like', "%{$search}%");
            })->orderBy('nomor_arsip')->get();
        } elseif ($jenis === 'ski') {
            $data = Ski::when($search, function($q, $search) {
                $q->where('nomor_arsip', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            })->orderBy('nomor_arsip')->get();
        } else {
            $data = Orr::when($search, function($q, $search) {
                $q->where('nomor_arsip', 'like', "%{$search}%")
                  ->orWhere('divisi', 'like', "%{$search}%")
                  ->orWhere('periode', 'like', "%{$search}%");
            })->orderBy('nomor_arsip')->get();
        }

        return view('pages.smm_ski_orr.index', compact('data', 'jenis', 'search'));
    }

    public function create(Request $request)
    {
        $jenis = $request->get('jenis', 'smm');
        return view('pages.smm_ski_orr.create', compact('jenis'));
    }

    public function store(Request $request)
    {
        $jenis = $request->jenis;

        if ($jenis === 'smm') {
            $validated = $request->validate([
                'nomor_arsip' => 'required|integer',
                'kode' => 'required|string',
                'tahun' => 'required|integer',
                'judul_dokumen' => 'required|string',
                'dokumen' => 'nullable|string',
                'pic' => 'nullable|string',
            ]);
            Smm::create($validated);
        } elseif ($jenis === 'ski') {
            $validated = $request->validate([
                'nomor_arsip' => 'required|integer',
                'nama' => 'required|string',
                'nik' => 'required|string',
                'tahun' => 'required|integer',
                'dokumen' => 'nullable|string',
                'pic' => 'nullable|string',
            ]);
            Ski::create($validated);
        } else {
            $validated = $request->validate([
                'nomor_arsip' => 'required|integer',
                'divisi' => 'required|string',
                'tahun' => 'required|integer',
                'periode' => 'required|string',
                'dokumen' => 'nullable|string',
                'pic' => 'nullable|string',
            ]);
            Orr::create($validated);
        }

        return redirect()->route('smm_ski_orr.index', ['jenis' => $jenis])->with('success', 'Data berhasil ditambahkan');
    }

    public function destroy($jenis, $id)
    {
        if ($jenis === 'smm') {
            Smm::findOrFail($id)->delete();
        } elseif ($jenis === 'ski') {
            Ski::findOrFail($id)->delete();
        } else {
            Orr::findOrFail($id)->delete();
        }

        return redirect()->route('smm_ski_orr.index', ['jenis' => $jenis])->with('success', 'Data berhasil dihapus');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,xls',
            'jenis' => 'required|string'
        ]);

        if ($request->jenis === 'smm') {
            Excel::import(new SmmImport, $request->file('file'));
        } elseif ($request->jenis === 'ski') {
            Excel::import(new SkiImport, $request->file('file'));
        } else {
            Excel::import(new OrrImport, $request->file('file'));
        }

        return redirect()->route('smm_ski_orr.index', ['jenis' => $request->jenis])->with('success', 'Import berhasil.');
    }

    public function export(Request $request)
    {
        $jenis = $request->get('jenis', 'smm');

        if ($jenis === 'smm') {
            return Excel::download(new SmmExport, 'data_smm.xlsx');
        } elseif ($jenis === 'ski') {
            return Excel::download(new SkiExport, 'data_ski.xlsx');
        } else {
            return Excel::download(new OrrExport, 'data_orr.xlsx');
        }
    }
}
