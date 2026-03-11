# Local Performance Baseline (Lighthouse)

Sumber: audit lokal headless pada `http://127.0.0.1:8000`.

## Ringkasan skor

| Halaman | Performance Score | FCP | LCP | Speed Index | TBT | CLS |
|---|---:|---:|---:|---:|---:|---:|
| `/` | 36 | 7.1s | 27.8s | 10.1s | 120ms | 0.419 |
| `/kegiatan/berita` | 39 | 6.1s | 14.9s | 6.1s | 90ms | 0.486 |
| `/kegiatan/galeri` | 35 | 5.8s | 16.0s | 7.0s | 120ms | 0.591 |
| `/kontak` | 58 | 6.3s | 14.1s | 6.5s | 110ms | 0.001 |

## Interpretasi cepat

- Bottleneck terbesar saat ini ada di **rendering visual awal (FCP/LCP)**, bukan di blocking JS (TBT relatif rendah).
- CLS masih tinggi di beberapa halaman (`/`, `berita`, `galeri`) sehingga stabilitas layout masih perlu ditingkatkan.
- Halaman `kontak` paling stabil untuk layout (CLS sangat kecil) dan skornya paling baik.

## Lokasi report JSON mentah

- `storage/app/performance/127-0-0-1-8000.json`
- `storage/app/performance/127-0-0-1-8000-kegiatan-berita.json`
- `storage/app/performance/127-0-0-1-8000-kegiatan-galeri.json`
- `storage/app/performance/127-0-0-1-8000-kontak.json`

## Catatan validitas

- Ini baseline **lokal** (single environment), belum mewakili jaringan mobile real user.
- Untuk menyelesaikan fase uji lintas perangkat, perlu jalankan checklist di `docs/performance-rollout-checklist.md` pada device nyata (Android/iPhone/Desktop).
