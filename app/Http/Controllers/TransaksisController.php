<?php

namespace App\Http\Controllers;

use App\Models\Pakets;
use App\Models\Pelanggans;
use App\Models\Transaksis;
use Illuminate\Http\Request;

class TransaksisController extends Controller
{
    // Menampilkan semua transaksi
    public function index()
    {
        $transaksis = Transaksis::with([
            'pelanggan',
            'paket',
        ])->latest()->get();

        return view('transaksis.index', compact('transaksis'));
    }

    // Menampilkan form tambah transaksi
    public function create()
    {
        $pelanggans = Pelanggans::all();
        $pakets = Pakets::all();

        return view('transaksis.create', compact(
            'pelanggans',
            'pakets'
        ));
    }

    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        Transaksis::create($this->validateAndCalculate($request));

        return redirect()->route('transaksis.index')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

    // Menampilkan detail transaksi
    public function show(Transaksis $transaksi)
    {
        $transaksi->load(['pelanggan', 'paket']);

        return view('transaksis.show', compact('transaksi'));
    }

    // Menampilkan form edit transaksi
    public function edit(Transaksis $transaksi)
    {
        $pelanggans = Pelanggans::all();
        $pakets = Pakets::all();

        return view('transaksis.edit', compact(
            'transaksi',
            'pelanggans',
            'pakets'
        ));
    }

    // Mengupdate transaksi
    public function update(Request $request, Transaksis $transaksi)
    {
        $transaksi->update($this->validateAndCalculate($request));

        return redirect()->route('transaksis.index')
            ->with('success', 'Transaksi berhasil diperbarui');
    }

    // Menghapus transaksi
    public function destroy(Transaksis $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksis.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }

    private function validateAndCalculate(Request $request): array
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'paket_id' => 'required|exists:pakets,id',
            'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_masuk',
            'berat' => 'required|integer|min:1',
            'status_bayar' => 'required|in:lunas,belum lunas',
            'status_laundry' => 'required|in:proses,selesai,diambil',
        ]);

        $paket = Pakets::findOrFail($validated['paket_id']);
        $harga = $paket->harga;

        return array_merge($validated, [
            'harga' => $harga,
            'total_harga' => $harga * $validated['berat'],
        ]);
    }
}
