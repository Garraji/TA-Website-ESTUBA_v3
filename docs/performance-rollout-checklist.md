# Performance Rollout Checklist

## Phase 9 — Uji lintas perangkat & jaringan

### Target halaman
- `/` (beranda)
- `/kegiatan/berita`
- `/kegiatan/berita/{slug}`
- `/kegiatan/galeri`
- `/kontak`

### Skenario device
- Android kelas menengah (Chrome)
- iPhone/Safari
- Desktop Chrome/Edge

### Skenario jaringan
- Wi-Fi normal
- Simulasi 4G
- Simulasi Slow 4G (throttling DevTools)

### Checklist teknis
- [ ] Hero image halaman utama tampil cepat (tanpa blank lama)
- [ ] Navigasi antar halaman tidak terasa "tertahan"
- [ ] Tidak ada ikon hilang setelah migrasi Bootstrap Icons
- [ ] Tidak ada layout shift besar saat gambar dimuat
- [ ] Scroll dan interaksi tetap halus di mobile
- [ ] Komponen galeri/lightbox tetap normal

### Metrik yang dicatat
- [ ] LCP
- [ ] CLS
- [ ] INP
- [ ] Total transfer size
- [ ] Request count

---

## Phase 10 — Monitoring pasca rilis (7–14 hari)

### Hari 1 (setelah deploy)
- [ ] Ambil baseline baru metrik Core Web Vitals
- [ ] Cek error browser console pada halaman target
- [ ] Cek network waterfall untuk asset cache hit

### Hari 3–7
- [ ] Pantau tren LCP mobile
- [ ] Pantau error rate frontend
- [ ] Validasi tidak ada regresi visual

### Hari 14
- [ ] Bandingkan metrik sebelum vs sesudah optimasi
- [ ] Putuskan iterasi lanjutan (misalnya kompresi aset gambar fisik)

---

## Catatan server
- Konfigurasi cache + kompresi utama untuk Apache/Laragon ada di `public/.htaccess`.
- Jika production memakai Nginx, kebijakan cache/kompresi setara harus dikonfigurasi di file virtual host Nginx.
