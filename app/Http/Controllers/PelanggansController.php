<?php

namespace App\Http\Controllers;

use App\Models\Pelanggans;
use Illuminate\Http\Request;

class PelanggansController extends Controller
{
    // Menampilkan semua pelanggan
    public function index()
    {
        $pelanggans = Pelanggans::all();

        return view('pelanggans.index', compact('pelanggans'));
    }

    // Menampilkan form tambah pelanggan
    public function create()
    {
        return view('pelanggans.create');
    }

    // Menyimpan data pelanggan
    public function store(Request $request)
    {
        Pelanggans::create($this->validatePelanggan($request));

        return redirect()->route('pelanggans.index')
            ->with('success', 'Order Pelanggan berhasil ditambahkan');
    }

    // Menampilkan detail pelanggan
    public function show(Pelanggans $pelanggan)
    {
        $pelanggan->load('transaksis.paket');

        return view('pelanggans.show', compact('pelanggan'));
    }

    // Menampilkan form edit pelanggan
    public function edit(Pelanggans $pelanggan)
    {
        return view('pelanggans.edit', compact('pelanggan'));
    }

    // Mengupdate data pelanggan
    public function update(Request $request, Pelanggans $pelanggan)
    {
        $pelanggan->update($this->validatePelanggan($request));

        return redirect()->route('pelanggans.index')
            ->with('success', 'Order Pelanggan berhasil diperbarui');
    }

    // Menghapus pelanggan
    public function destroy(Pelanggans $pelanggan)
    {
        $pelanggan->delete();

        return redirect()->route('pelanggans.index')
            ->with('success', 'Order Pelanggan berhasil dihapus');
    }

    private function validatePelanggan(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
        ]);
    }
}
