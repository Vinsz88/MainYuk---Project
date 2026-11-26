<?php

namespace App\Http\Controllers;

use App\Models\JenisOlahraga;
use App\Models\Lapangan;
use Illuminate\Http\Request;

// VERSI V2 (db_mainyuk) — disesuaikan dengan ERD yang dikonfirmasi 17 Nov 2026:
// lapangan pakai id_lapangan (varchar 5), id_jenis, nama_lapangan.
// Versi lama pakai id angka, nama, dan jenis_olahraga_id — jangan dipakai lagi.
class LapanganController extends Controller
{
    // GET /lapangan — daftar semua lapangan beserta jenis olahraganya.
    public function index()
    {
        $lapangan = Lapangan::with('jenisOlahraga')->orderBy('nama_lapangan')->get();

        return view('lapangan.index', compact('lapangan'));
    }

    // GET /lapangan/create — form tambah lapangan.
    // Form butuh daftar jenis olahraga untuk dropdown.
    public function create()
    {
        $jenisOlahraga = JenisOlahraga::orderBy('nama_jenis')->get();

        return view('lapangan.create', compact('jenisOlahraga'));
    }

    // POST /lapangan — simpan lapangan baru dari form.
    // id_lapangan diisi manual (mis. LP009), karena PK-nya kode varchar(5), bukan auto-increment.
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_lapangan' => 'required|string|max:5|unique:lapangan,id_lapangan',
            'nama_lapangan' => 'required|string|max:50',
            'id_jenis' => 'required|exists:jenis_olahraga,id_jenis',
            'harga_per_jam' => 'required|integer|min:0',
            'lokasi' => 'required|string|max:255',
            'status' => 'required|in:tersedia,tidak_tersedia',
        ]);

        Lapangan::create($data);

        return redirect()->route('lapangan.index')
            ->with('sukses', 'Lapangan berhasil ditambahkan.');
    }

    // GET /lapangan/{id} — detail satu lapangan + riwayat booking-nya.
    public function show(Lapangan $lapangan)
    {
        $lapangan->load(['jenisOlahraga', 'booking.user']);

        return view('lapangan.show', compact('lapangan'));
    }

    // GET /lapangan/{id}/edit — form ubah lapangan.
    public function edit(Lapangan $lapangan)
    {
        $jenisOlahraga = JenisOlahraga::orderBy('nama_jenis')->get();

        return view('lapangan.edit', compact('lapangan', 'jenisOlahraga'));
    }

    // PUT /lapangan/{id} — simpan perubahan lapangan.
    public function update(Request $request, Lapangan $lapangan)
    {
        $data = $request->validate([
            'nama_lapangan' => 'required|string|max:50',
            'id_jenis' => 'required|exists:jenis_olahraga,id_jenis',
            'harga_per_jam' => 'required|integer|min:0',
            'lokasi' => 'required|string|max:255',
            'status' => 'required|in:tersedia,tidak_tersedia',
        ]);

        $lapangan->update($data);

        return redirect()->route('lapangan.index')
            ->with('sukses', 'Lapangan berhasil diubah.');
    }

    // DELETE /lapangan/{id} — hapus lapangan.
    // Sengaja ditahan kalau lapangan masih punya booking, supaya
    // riwayat booking tidak ikut hilang tanpa sengaja.
    public function destroy(Lapangan $lapangan)
    {
        if ($lapangan->booking()->exists()) {
            return redirect()->route('lapangan.index')
                ->with('gagal', 'Lapangan tidak bisa dihapus karena masih punya booking.');
        }

        $lapangan->delete();

        return redirect()->route('lapangan.index')
            ->with('sukses', 'Lapangan berhasil dihapus.');
    }
}
