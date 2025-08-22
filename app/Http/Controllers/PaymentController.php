<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PaymentImport;
use App\Exports\PaymentExport;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $sort_by = $request->get('sort_by', 'arsip'); // default urut arsip
        $order = $request->get('order', 'asc');
        $search = $request->get('search');

        $payments = Payment::when($search, function($query, $search) {
                $query->where('arsip', 'like', "%{$search}%")
                      ->orWhere('jenis_dokumen', 'like', "%{$search}%")
                      ->orWhere('no_referensi', 'like', "%{$search}%")
                      ->orWhere('keterangan_pembayaran', 'like', "%{$search}%");
            })
            ->when($sort_by === 'arsip', function($query) use ($order) {
                // arsip diurut numerik
                $query->orderByRaw("CAST(arsip AS UNSIGNED) {$order}");
            }, function($query) use ($sort_by, $order) {
                // selain arsip urut biasa
                $query->orderBy($sort_by, $order);
            })
            ->get();

        return view('pages.payment.index', compact('payments', 'sort_by', 'order', 'search'));
    }

    public function create()
    {
        return view('pages.payment.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'arsip' => 'required|integer',
            'tanggal_pembuatan' => 'nullable|date',
            'jenis_dokumen' => 'nullable|string',
            'no_referensi' => 'nullable|string',
            'nilai' => 'nullable|numeric',
            'keterangan_pembayaran' => 'nullable|string',
            'dokumen' => 'nullable|string',
            'disetujui' => 'nullable|string',
            'pencairan_pengembalian' => 'nullable|string',
            'ket' => 'nullable|string',
        ]);

        // Geser nomor arsip jika sudah ada
        Payment::where('arsip', '>=', $validated['arsip'])
            ->increment('arsip');

        Payment::create($validated);

        return redirect()->route('payment.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Payment $payment)
    {
        return view('pages.payment.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'arsip' => 'required|integer',
            'tanggal_pembuatan' => 'nullable|date',
            'jenis_dokumen' => 'nullable|string',
            'no_referensi' => 'nullable|string',
            'nilai' => 'nullable|numeric',
            'keterangan_pembayaran' => 'nullable|string',
            'dokumen' => 'nullable|string',
            'disetujui' => 'nullable|string',
            'pencairan_pengembalian' => 'nullable|string',
            'ket' => 'nullable|string',
        ]);

        if ($validated['arsip'] != $payment->arsip) {
            Payment::where('arsip', '>=', $validated['arsip'])
                ->where('id', '!=', $payment->id)
                ->increment('arsip');
        }

        $payment->update($validated);

        return redirect()->route('payment.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payment.index')->with('success', 'Data berhasil dihapus');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return redirect()->route('payment.index')->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
        }

        Payment::whereIn('id', $ids)->delete();

        $this->reorderArsip();

        return redirect()->route('payment.index')->with('success', 'Data terpilih berhasil dihapus dan arsip dirapikan.');
    }

    private function reorderArsip()
    {
        $all = Payment::orderBy('arsip')->get();
        $num = 1;
        foreach ($all as $item) {
            $item->arsip = $num++;
            $item->save();
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,xls',
        ]);

        Excel::import(new PaymentImport, $request->file('file'));

        return redirect()->route('payment.index')->with('success', 'Import berhasil.');
    }

    public function export()
    {
        return Excel::download(new PaymentExport, 'data_payment.xlsx');
    }
}
