# One2Kost

**Sistem Informasi Kost Modern** — platform penyewaan dan pengelolaan kost dengan cek jadwal kamar langsung, sistem antrian otomatis, opsi DP 50%, dan pengelolaan tagihan yang rapi.

**Demo:** [one2kost.up.railway.app](https://one2kost.up.railway.app)

---

## Fitur Utama

### Untuk Calon Penyewa & Penghuni
- **Katalog kamar** lengkap dengan foto, ukuran, fasilitas, serta tarif bulanan dan tahunan
- **Status kamar real-time:** Tersedia, Terisi, dan Konfirmasi
- **Cek jadwal & antrian:** pilih tanggal masuk dan durasi sewa (1–24 bulan)
- **Deteksi bentrok jadwal otomatis** dan **daftar tunggu** jika kamar sedang terisi
- **Pembayaran fleksibel:** lunas 100% atau DP 50%
- **Unggah bukti transfer** langsung dari dashboard penyewa dengan kode booking unik
- **Kwitansi/invoice PDF** yang bisa diunduh
- **Pengingat perpanjangan sewa**
- **Riwayat sewa, laporan kendala, dan pencatatan tamu**

### Untuk Pengelola
- Manajemen data kamar, penghuni, dan tarif
- Verifikasi pembayaran (maksimal 1×24 jam)
- Pemantauan hunian dan jadwal kamar dalam satu portal
- Penanganan laporan kendala dari penghuni

---

## Desain Responsif

Tampilan One2Kost dirancang **responsive**, sehingga nyaman dibuka di berbagai perangkat:

- **Smartphone** — navigasi bawah yang mudah dijangkau ibu jari
- **Tablet** — tata letak kartu menyesuaikan lebar layar
- **Laptop & desktop** — tampilan katalog multi-kolom yang lega

---

## 🔄 Alur Booking

1. **Pilih kamar & tanggal masuk** — tentukan unit dan durasi sewa dari katalog
2. **Validasi jadwal** — sistem mengecek bentrok; jika terisi, pengajuan masuk daftar tunggu
3. **Transfer & unggah bukti bayar** — pilih lunas atau DP 50%
4. **Verifikasi & check-in** — setelah disetujui pengelola, status kamar aktif dan kwitansi PDF tersedia

---

## 🛠️ Teknologi

- **Framework**: Laravel 13, Livewire 4, Tailwind CSS v4 & Alpine.js.
- **Database:** MySQL
- **Deployment:** [Railway](https://railway.app)


---

## 👤 Pembuat

Dibuat oleh [@ulzptrzz](https://github.com/ulzptrzz).
