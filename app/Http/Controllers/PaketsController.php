<?php

namespace App\Http\Controllers;

use App\Models\Pakets;
use Illuminate\Http\Request;

class PaketsController extends Controller
{
    // Menampilkan daftar layanan
    public function index()
    {
        $pakets = Pakets::all();

        return view('pakets.index', compact('pakets'));
    }

    // Form tambah layanan
    public function create()
    {
        return view('pakets.create');
    }

    // Menyimpan layanan
    public function store(Request $request)
    {
        Pakets::create($this->validatePaket($request));

        return redirect()->route('pakets.index')
            ->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Detail layanan
    public function show(Pakets $paket)
    {
        return view('pakets.show', compact('paket'));
    }

    // Form edit layanan
    public function edit(Pakets $paket)
    {
        return view('pakets.edit', compact('paket'));
    }

    // Update layanan
    public function update(Request $request, Pakets $paket)
    {
        $paket->update($this->validatePaket($request));

        return redirect()->route('pakets.index')
            ->with('success', 'Layanan berhasil diubah!');
    }

    // Hapus layanan
    public function destroy(Pakets $paket)
    {
        if ($paket->transaksis()->exists()) {
            return redirect()->route('pakets.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }

        $paket->delete();

        return redirect()->route('pakets.index')
            ->with('success', 'Layanan berhasil dihapus!');
    }

    private function validatePaket(Request $request): array
    {
        return $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'estimasi' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);
    }
}
