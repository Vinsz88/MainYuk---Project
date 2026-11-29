<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public const STATUS_LIST = [
        'Menunggu',
        'Dikonfirmasi',
        'Dibatalkan',
        'Selesai',
    ];

    // GET /booking — daftar semua booking beserta user dan lapangan.
    public function index(): View
    {
        $booking = Booking::with(['user', 'lapangan.jenisOlahraga'])
            ->orderByDesc('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('booking.index', compact('booking'));
    }

    // GET /booking/create — form tambah booking baru.
    public function create(): View
    {
        $lapangan = Lapangan::with('jenisOlahraga')
            ->where('status', 'tersedia')
            ->orderBy('nama_lapangan')
            ->get();
        $user = User::orderBy('nama_user')->get();

        return view('booking.create', compact('lapangan', 'user'));
    }

    // POST /booking — simpan booking baru dengan generate ID & cek bentrok jadwal.
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBooking($request, false);
        $lapangan = Lapangan::findOrFail($data['id_lapangan']);

        if ($lapangan->status !== 'tersedia') {
            return back()->withInput()->withErrors([
                'id_lapangan' => 'Lapangan sedang tidak tersedia untuk dibooking.',
            ]);
        }

        $jamMulai = $this->normalizeTime($data['jam_mulai']);
        $jamSelesai = $this->normalizeTime($data['jam_selesai']);
        $status = $data['status'] ?? 'Menunggu';

        if ($status !== 'Dibatalkan' && $this->hasScheduleConflict($data['id_lapangan'], $data['tanggal'], $jamMulai, $jamSelesai)) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Jadwal bentrok! Lapangan sudah dibooking pada tanggal dan jam tersebut.',
            ]);
        }

        Booking::create([
            'id_booking' => $this->generateIdBooking(),
            'id_user' => $data['id_user'],
            'id_lapangan' => $data['id_lapangan'],
            'tanggal' => $data['tanggal'],
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'total_harga' => $this->calculateTotalHarga($lapangan, $jamMulai, $jamSelesai),
            'status' => $status,
        ]);

        return redirect()->route('booking.index')
            ->with('sukses', 'Booking berhasil ditambahkan.');
    }

    // GET /booking/{booking} — detail satu booking.
    public function show(Booking $booking): View
    {
        $booking->load(['user', 'lapangan.jenisOlahraga']);

        return view('booking.show', compact('booking'));
    }

    // GET /booking/{booking}/edit — form ubah booking.
    public function edit(Booking $booking): View
    {
        $lapangan = Lapangan::with('jenisOlahraga')->orderBy('nama_lapangan')->get();
        $user = User::orderBy('nama_user')->get();
        $statusList = self::STATUS_LIST;

        return view('booking.edit', compact('booking', 'lapangan', 'user', 'statusList'));
    }

    // PUT /booking/{booking} — simpan perubahan booking.
    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $data = $this->validateBooking($request, true);
        $lapangan = Lapangan::findOrFail($data['id_lapangan']);

        if ($data['status'] !== 'Dibatalkan' && $lapangan->status !== 'tersedia') {
            return back()->withInput()->withErrors([
                'id_lapangan' => 'Lapangan sedang tidak tersedia untuk dibooking.',
            ]);
        }

        $jamMulai = $this->normalizeTime($data['jam_mulai']);
        $jamSelesai = $this->normalizeTime($data['jam_selesai']);

        if ($data['status'] !== 'Dibatalkan' && $this->hasScheduleConflict($data['id_lapangan'], $data['tanggal'], $jamMulai, $jamSelesai, $booking->id_booking)) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Jadwal bentrok! Lapangan sudah dibooking pada tanggal dan jam tersebut.',
            ]);
        }

        $booking->update([
            'id_user' => $data['id_user'],
            'id_lapangan' => $data['id_lapangan'],
            'tanggal' => $data['tanggal'],
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'total_harga' => $this->calculateTotalHarga($lapangan, $jamMulai, $jamSelesai),
            'status' => $data['status'],
        ]);

        return redirect()->route('booking.index')
            ->with('sukses', 'Booking berhasil diubah.');
    }

    // DELETE /booking/{booking} — hapus data booking.
    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()->route('booking.index')
            ->with('sukses', 'Booking berhasil dihapus.');
    }

    private function validateBooking(Request $request, bool $statusRequired): array
    {
        $statusRule = $statusRequired ? 'required' : 'nullable';

        return $request->validate([
            'id_user' => 'required|exists:user,id_user',
            'id_lapangan' => 'required|exists:lapangan,id_lapangan',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i,H:i:s',
            'jam_selesai' => 'required|date_format:H:i,H:i:s|after:jam_mulai',
            'status' => $statusRule . '|in:' . implode(',', self::STATUS_LIST),
        ]);
    }

    private function normalizeTime(string $time): string
    {
        return Carbon::parse($time)->format('H:i:s');
    }

    // Cek bentrok per id_lapangan + tanggal + rentang jam (abaikan booking yang dibatalkan).
    private function hasScheduleConflict(
        string $idLapangan,
        string $tanggal,
        string $jamMulai,
        string $jamSelesai,
        ?string $ignoreIdBooking = null
    ): bool {
        return Booking::where('id_lapangan', $idLapangan)
            ->whereDate('tanggal', $tanggal)
            ->where('status', '!=', 'Dibatalkan')
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->when($ignoreIdBooking, fn ($query) => $query->where('id_booking', '!=', $ignoreIdBooking))
            ->exists();
    }

    private function calculateTotalHarga(Lapangan $lapangan, string $jamMulai, string $jamSelesai): int
    {
        $durasiMenit = Carbon::parse($jamMulai)->diffInMinutes(Carbon::parse($jamSelesai));

        return (int) round(($durasiMenit / 60) * $lapangan->harga_per_jam);
    }

    // Generate kode PK varchar(5) otomatis, mis. BK001, BK002, dst.
    private function generateIdBooking(): string
    {
        $maxNumber = Booking::where('id_booking', 'like', 'BK%')
            ->pluck('id_booking')
            ->map(fn (string $id) => (int) substr($id, 2))
            ->max() ?? 0;

        return 'BK' . str_pad((string) ($maxNumber + 1), 3, '0', STR_PAD_LEFT);
    }
}
