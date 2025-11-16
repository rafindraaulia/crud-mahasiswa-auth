<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan daftar semua mahasiswa.
     * (CREATE dan READ form ada di sini)
     */
    public function index(): View
    {
        // Ambil semua data mahasiswa, urutkan dari yang terbaru
        $mahasiswas = Mahasiswa::latest()->paginate(10); // Paginate untuk data yang banyak
        
        // Kembalikan view 'mahasiswa.index' dengan data mahasiswas
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Menyimpan data mahasiswa baru ke database.
     * (CREATE logic)
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi input
        $request->validate([
            'nim' => 'required|string|unique:mahasiswas|max:15',
            'nama' => 'required|string|max:255',
            'fakultas' => 'required|string|max:255',
        ]);

        // 2. Buat data mahasiswa baru
        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'fakultas' => $request->fakultas,
        ]);

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data mahasiswa.
     * (UPDATE form)
     */
    public function edit(Mahasiswa $mahasiswa): View
    {
        // Laravel otomatis mencari mahasiswa berdasarkan ID di URL
        // Ini disebut "Route Model Binding"
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Memperbarui data mahasiswa di database.
     * (UPDATE logic)
     */
    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        // 1. Validasi input
        $request->validate([
            'nim' => 'required|string|max:15|unique:mahasiswas,nim,' . $mahasiswa->id, // Abaikan nim saat ini
            'nama' => 'required|string|max:255',
            'fakultas' => 'required|string|max:255',
        ]);

        // 2. Update data mahasiswa
        $mahasiswa->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'fakultas' => $request->fakultas,
        ]);

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Menghapus data mahasiswa dari database.
     * (DELETE logic)
     */
    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        // Hapus data mahasiswa
        $mahasiswa->delete();

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}