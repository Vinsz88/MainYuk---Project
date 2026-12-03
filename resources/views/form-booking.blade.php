<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Form Booking | MainYuk!</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&family=Plus+Jakarta+Sans:wght@800&family=Poppins:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="site-card site-card--full-chrome">
  @include('partials.navbar', ['activeMenu' => 'lapangan'])

  <main class="page-body">
    <a class="back" href="{{ route('pilih-lapangan') }}" aria-label="Kembali">
      <svg viewBox="0 0 75 68" fill="none" stroke="#000" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"><path d="M72 34H6M34 5L5 34l29 29"/></svg>
    </a>
    <h1 class="title">Form Booking</h1>
    <p class="subtitle">Lengkapi Detail Pemesanan Kamu</p>

    <div class="court-summary">
      <div class="foto"><img id="lFoto" src="{{ asset('images/futsal-1.jpeg') }}" alt="Lapangan"></div>
      <div>
        <div class="nama" id="lNama">Memuat lapangan...</div>
        <div class="meta"><svg class="star" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><span id="lJenis">-</span></div>
        <div class="meta"><svg class="pin" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg><span id="lLokasi">-</span></div>
      </div>
    </div>

    <div id="jadwalTerisiBox" style="display:none; margin-top:16px; padding:12px 16px; border-radius:14px; background:#f8fafc; border:1px solid var(--line); font-size:14px; color:var(--navy);"></div>
    <div id="errorBox" style="display:none; margin-top:16px; padding:12px 16px; border-radius:14px; background:#fee2e2; color:#991b1b; font-size:14px;"></div>

    <form class="booking-form" id="formBooking">
      <div class="field-group">
        <label for="id_user">Nama Pemesan</label>
        <div class="field has-chev">
          <svg class="ico" viewBox="0 0 78 80" style="stroke-width:5"><circle cx="39" cy="22" r="17"/><path d="M4 77c0-22 14-33 35-33s35 11 35 33"/></svg>
          <select id="id_user" name="id_user" required>
            @foreach($users as $u)
              <option value="{{ $u->id_user }}" @selected(($loggedInUser['id_user'] ?? '') === $u->id_user)>
                {{ $u->nama_user }} ({{ $u->id_user }})
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="field-group">
        <label for="tgl">Tanggal Booking</label>
        <div class="field">
          <svg class="ico" viewBox="0 0 68 72" style="stroke-width:5"><rect x="3" y="10" width="62" height="58" rx="10"/><path d="M3 24h62M20 3v14M48 3v14M16 44h2M26 44h24M16 56h2M26 56h24"/></svg>
          <input type="date" id="tgl" name="tanggal" required>
        </div>
      </div>

      <div class="field-group">
        <label for="jam">Jam Mulai</label>
        <div class="field has-chev">
          <svg class="ico" viewBox="0 0 74 74" style="stroke-width:5"><circle cx="37" cy="37" r="33"/><path d="M37 14v26l12 14"/></svg>
          <select id="jam" name="jam" required>
            <option value="" selected disabled>Pilih jam</option>
            @for($h = 8; $h <= 20; $h++)
              @php $jamStr = str_pad((string) $h, 2, '0', STR_PAD_LEFT) . ':00'; @endphp
              <option value="{{ $jamStr }}">{{ $jamStr }}</option>
            @endfor
          </select>
        </div>
      </div>

      <div class="field-group">
        <label for="durasi">Durasi</label>
        <div class="field has-chev">
          <svg class="ico" viewBox="0 0 74 74" style="stroke-width:5"><circle cx="37" cy="37" r="33"/><path d="M37 14v26l12 14"/></svg>
          <select id="durasi" name="durasi">
            <option value="1" selected>1 jam</option>
            <option value="2">2 jam</option>
            <option value="3">3 jam</option>
            <option value="4">4 jam</option>
          </select>
        </div>
      </div>

      <div class="total">
        <h2>Total Harga</h2>
        <p id="total">Rp 0</p>
      </div>

      <button class="btn btn--block" type="submit" id="submitBtn">
        Konfirmasi Booking
        <svg viewBox="0 0 56 40"><path d="M3 20h48M33 4l18 16-18 16"/></svg>
      </button>
    </form>
  </main>
</div>

<footer class="footer">
  <img src="{{ asset('images/logo-2.jpeg') }}" alt="Logo MainYuk!">
  <p>Main lebih seru bersama MainYuk!</p>
</footer>

<script>
  const IMAGE_BASE = "{{ asset('images') }}";
  const ID_LAPANGAN = @json($idLapangan);
  const API_LAPANGAN_DETAIL = "{{ url('/api/lapangan') }}/" + encodeURIComponent(ID_LAPANGAN);
  const API_BOOKING_URL = "{{ url('/api/booking') }}";
  const SUCCESS_URL = "{{ route('booking-berhasil') }}";

  let hargaPerJam = 0;

  function resolveCourtImage(item) {
    const namaJenis = (item.jenis_olahraga?.nama_jenis || "").toLowerCase();
    const isCabang2 = (item.lokasi || "").toLowerCase().includes("2");
    const suffix = isCabang2 ? "2.jpeg" : "1.jpeg";

    if (namaJenis.includes("badminton")) return `${IMAGE_BASE}/badmin-${suffix}`;
    if (namaJenis.includes("padel")) return `${IMAGE_BASE}/padel-${suffix}`;
    if (namaJenis.includes("mini")) return `${IMAGE_BASE}/minsoc-${suffix}`;
    return `${IMAGE_BASE}/futsal-${suffix}`;
  }

  const rupiah = n => "Rp " + Number(n).toLocaleString("id-ID");
  const durasiEl = document.getElementById("durasi");
  const totalEl = document.getElementById("total");
  const tglEl = document.getElementById("tgl");
  const errorBox = document.getElementById("errorBox");
  const jadwalBox = document.getElementById("jadwalTerisiBox");

  function hitungTotal() {
    totalEl.textContent = rupiah(hargaPerJam * Number(durasiEl.value));
  }

  function showError(msg) {
    errorBox.textContent = msg;
    errorBox.style.display = "block";
  }

  function hideError() {
    errorBox.style.display = "none";
  }

  async function loadDetail(tanggal = "") {
    const url = tanggal ? `${API_LAPANGAN_DETAIL}?tanggal=${encodeURIComponent(tanggal)}` : API_LAPANGAN_DETAIL;

    try {
      const res = await fetch(url, { headers: { "Accept": "application/json" } });
      const json = await res.json();

      if (!res.ok || !json.data) {
        showError(json.message || "Lapangan tidak ditemukan.");
        return;
      }

      const lap = json.data;
      hargaPerJam = Number(lap.harga_per_jam || 0);
      document.getElementById("lNama").textContent = lap.nama_lapangan;
      document.getElementById("lFoto").src = resolveCourtImage(lap);
      document.getElementById("lJenis").innerHTML = `<strong>${lap.jenis_olahraga?.nama_jenis || '-'}</strong> (${rupiah(hargaPerJam)}/jam)`;
      document.getElementById("lLokasi").textContent = lap.lokasi;
      hitungTotal();

      const bookings = lap.booking || [];
      if (tanggal && bookings.length > 0) {
        const list = bookings.map(b => `${b.jam_mulai.slice(0, 5)}–${b.jam_selesai.slice(0, 5)} (${b.status})`).join(", ");
        jadwalBox.textContent = `Jadwal sudah terisi pada ${tanggal}: ${list}`;
        jadwalBox.style.display = "block";
      } else if (tanggal) {
        jadwalBox.textContent = `Semua jam tersedia pada ${tanggal}.`;
        jadwalBox.style.display = "block";
      } else {
        jadwalBox.style.display = "none";
      }
    } catch (err) {
      showError("Gagal memuat detail lapangan.");
    }
  }

  const today = new Date().toLocaleDateString("en-CA");
  tglEl.min = today;
  tglEl.value = today;

  durasiEl.addEventListener("change", hitungTotal);
  tglEl.addEventListener("change", () => loadDetail(tglEl.value));

  document.getElementById("formBooking").addEventListener("submit", async e => {
    e.preventDefault();
    hideError();

    const f = e.target;
    const d = Number(f.durasi.value);
    const jamMulai = f.jam.value;
    const mulaiJam = parseInt(jamMulai.split(":")[0], 10);
    const akhirJam = mulaiJam + d;

    if (akhirJam > 23) {
      showError("Jam selesai maksimal pukul 23:00. Silakan kurangi durasi atau pilih jam lebih awal.");
      return;
    }

    const jamSelesai = String(akhirJam).padStart(2, "0") + ":00";

    try {
      const res = await fetch(API_BOOKING_URL, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "Accept": "application/json"
        },
        body: JSON.stringify({
          id_user: f.id_user.value,
          id_lapangan: ID_LAPANGAN,
          tanggal: f.tanggal.value,
          jam_mulai: jamMulai,
          jam_selesai: jamSelesai
        })
      });

      const json = await res.json();

      if (!res.ok) {
        showError(json.message || "Gagal membuat booking.");
        return;
      }

      location.href = `${SUCCESS_URL}?id_booking=${encodeURIComponent(json.data.id_booking)}`;
    } catch (err) {
      showError("Terjadi kesalahan koneksi saat mengirim booking.");
    }
  });

  loadDetail(today);
</script>
</body>
</html>
