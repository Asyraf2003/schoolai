# PageSpeed homepage dan media responsif

## Baseline produksi

Dua laporan pengguna pada 1 Desember 2026 memakai Lighthouse 13.6.0, Moto G
Power, Slow 4G, dan Headless Chromium 157. Laporan pukul 11.44 WIB memakai JS
`index-DUUw1H3j.js` dan mencatat Performance 89. Laporan pukul 13.34 WIB
memakai JS `index-DdXfs7i5.js` dan mencatat Performance 88. Keduanya mencatat
LCP 3,8 detik, FCP 1,0 detik, CLS 0, dan estimasi penghematan gambar 958 KiB.
Deploy testimoni di antara dua laporan itu tidak mengubah temuan gambar.

Enam run Lighthouse 13.6.0 dari mesin lokal memakai konfigurasi lab mobile
yang sama antarrun. Posisi LCP selalu `.hero__description`. Metrik simulasi
dan waktu trace dipisahkan agar keduanya dapat dibandingkan dengan benar.

| Perlakuan | Performance | LCP simulasi (ms) | Byte pertama di trace (ms) | Jeda render setelah byte pertama (ms) |
| --- | ---: | ---: | ---: | ---: |
| Baseline 1 | 89 | 2315 | 2829 | 237 |
| Baseline 2 | 89 | 2316 | 5654 | 253 |
| Baseline 3 | 88 | 2311 | 9395 | 235 |
| Blokir poster About 1 | 77 | 3931 | 5698 | 267 |
| Blokir poster About 2 | 79 | 3890 | 4173 | 286 |
| Blokir poster About 3 | 81 | 3838 | 1775 | 244 |

Percobaan memblokir tiga URL poster About melalui
`--blocked-url-patterns '*site/about-v2/*-poster-v1.webp'` pada browser
Lighthouse. Variasi waktu koneksi dan respons awal membuat selisih antarrun
belum dapat dikaitkan dengan poster. Optimasi gambar pada tahap ini bertujuan
mengurangi byte. Investigasi dan perubahan terkait LCP ditunda atas keputusan
pemilik sampai pembahasan data mentah PageSpeed dilanjutkan.

## Logo header dan Best Practices

Audit `image-size-responsive` melaporkan logo lama 64×64 dengan kebutuhan
72×72 pada profil Lighthouse. PNG transparan dari pemilik berukuran 600×337.
Pemotongan latarnya juga melubangi huruf dan cincin, sehingga sumber untuk
uji pertama adalah artwork footer 192×192. WebP 144×144 terbit sebagai
`site/brand/logo-nav-v2.webp`. Ukurannya 8.352 byte dibanding 5.580 byte
untuk logo lama. Audit resolusi di checkout lokal lulus dan browser
terverifikasi memuat 144×144 pada 390 px/DPR 3 dan 1440 px/DPR 2.

Pengecekan URL polos sebelum upload menghasilkan 404 yang sempat tercache
oleh CDN. Uji lokal memakai `logo-nav-v2.webp?rev=2`, yang telah
diverifikasi byte demi byte. URL polos kemudian juga mengembalikan file
yang sama.

Pengecekan Chromium berikutnya mengonfirmasi logo 144 px dirender pada
38 CSS px di desktop 1440 px/DPR 1 dan 48 CSS px di mobile 390 px/DPR 3.
Elemen gambar, tautan, dan header tidak memiliki filter blur atau transform
saat disampel. Pada desktop DPR 1, tulisan melingkar tetap sulit dibaca
karena detail emblem dipadatkan menjadi 38 piksel layar. Kelulusan audit
resolusi tidak mengukur keterbacaan tulisan. Kontrak ukuran desktop 38–48 px
masih berlaku, sehingga perubahan ukuran perlu bukti layout navigasi.

Uji kedua membandingkan logo footer 144 px dengan turunan PNG pengguna
192 px pada header yang sama. Pada latar gelap, bagian emblem yang ikut
terpotong terlihat transparan. Pada desktop 38 px, kedua kandidat masih
sulit dibaca. Batch poster memakai kembali referensi logo produksi
`logo-nav-v1.webp`. Aset v2 dan ZIP percobaan terdahulu tidak mewakili
perubahan yang siap dirilis. Logo lama masih menjadi dependensi produksi.

## Varian poster About

Varian WebP dibuat dengan `cwebp -resize WIDTH 0 -q 78`. Ketiga lebar
mempertahankan aspek 16:9. Blade menyajikan `srcset` dan `sizes` melalui DOM
yang sama untuk ID, EN, dan AR. Ukuran slot meniru gutter halaman dan batas
lebar layout. Ketiga ukuran tersedia pada XS, SM, MD, LG, XL, dan 2XL.
Browser memilih berdasarkan lebar slot serta DPR. Poster stage desktop dan
fallback `src` tetap memakai gambar 1280 px. Perilaku pemutaran dan
reduced motion memakai controller About yang ada.

| Poster | 672 px | 960 px | 1280 px asli |
| --- | ---: | ---: | ---: |
| About | 5.822 B | 8.836 B | 15.800 B |
| Vision | 37.780 B | 64.884 B | 125.390 B |
| Mission | 69.248 B | 119.442 B | 238.720 B |
| Total | 112.850 B | 193.162 B | 379.910 B |

Varian 672 px mengurangi 267.060 B (70,3%) ketika browser memilih ketiganya.
Varian 960 px mengurangi 186.748 B (49,2%).

### Bukti pra-deploy

Keenam varian diambil dari CDN dan dibandingkan byte demi byte dengan hasil
CLI. Chromium lokal memilih kandidat berikut untuk ketiga poster. Pengujian
inline memakai reduced motion dan fixture dengan byte yang sama dengan CDN.
Pada lebar 1024 px ke atas, pengujian inline memakai fallback tanpa
IntersectionObserver. Stage desktop diuji terpisah dengan IntersectionObserver aktif.

| Viewport | DPR | Locale | Poster inline |
| ---: | ---: | --- | ---: |
| 360 | 2 | ID | 672 px |
| 390 | 1,75 | AR | 672 px |
| 640 | 1 | ID | 672 px |
| 768 | 1,25 | EN | 960 px |
| 1024 | 1 | ID | 960 px |
| 1280 | 1 | ID | 1280 px |
| 1536 | 1 | ID | 1280 px |

Stage 1440 px masih memakai URL poster asli. Pint, diff, struktur dan build
lulus. Suite PHP mencatat 278 lulus dan satu tes opsional dilewati. Pemilihan
kandidat di WebKit dan hasil Lighthouse produksi setelah deploy masih
`BLOCKED_BY_MISSING_EVIDENCE`.

## Kartu Program dan poster Gallery

Raw audit menyebut beberapa URL `site/school-life/` yang dibagikan oleh
kartu Program dan Gallery. Sebelumnya keduanya memakai gambar asli pada
setiap slot. Varian 480 dan 800 px memakai WebP kualitas 79 dengan rasio
gambar asli. Lebar gambar asli di `srcset` berasal dari dimensi file yang
diunduh. Kartu Program memakai ukuran slot dua kolom pada lebar di bawah
768 px dan empat kolom mulai 768 px. Dialog Program tetap meminta gambar
asli ketika dibuka. Gallery memberi anggaran sumber 88vw untuk poster
pembuka dan 40vw untuk ubin lain. Angka terakhir mencakup kolom tengah
animasi. Urutan 34 ubin, video, dan fallback grid tetap mengikuti aturan
Gallery yang ada.

| Uji Chromium | Sumber awal | Kandidat terpilih |
| --- | ---: | ---: |
| Program 390 px / DPR 1,75, delapan kartu | 1.435.588 B | 160.050 B |
| Program 390 px / DPR 3, delapan kartu | 1.435.588 B | 308.848 B |
| Gallery 390 px / DPR 1,75, 34 ubin dan hanya URL unik | 1.858.606 B | 209.102 B |
| Gallery 1440 px / DPR 1, 34 ubin dan hanya URL unik | 1.858.606 B | 468.122 B |
| Gallery 1536 px / DPR 2, 34 ubin dan hanya URL unik | 1.858.606 B | 1.858.606 B |

Pengukuran kartu dan ubin mencakup seluruh section yang digulir satu per
satu. Gallery memakai fallback tanpa JS untuk menguji pemilihan kandidat
dan resolusi poster pembuka. Angka dari ukuran file, tanpa header HTTP.
Jumlah antarsection tidak dijumlahkan karena beberapa URL dibagikan.
Ini belum menjadi ukuran transfer awal homepage di produksi.

## Keputusan dari laporan PageSpeed

Raw laporan pengguna menunjukkan LCP 3,8 detik dan FCP 1,0 detik. Laporan
yang ditempel memuat peluang gambar, CSS, reflow, dan rantai Cloudflare.
Bagian yang menunjukkan elemen LCP serta pembagian waktunya pada run
pengguna belum terekam di cuplikan. Enam JSON Lighthouse yang diambil
terpisah menunjukkan elemen deskripsi Hero yang sudah ada di HTML.
Laporan tersebut tidak membuktikan bahwa CSS utama, beacon, atau poster
menyebabkan LCP 3,8 detik pada run pengguna. Batch ini memperbaiki
pengiriman gambar dan tidak mengubah Hero maupun pengaturan cache HTML.

## Keputusan Cloudflare

Audit produksi `legacy-javascript-insight` mengaitkan 10.483 byte dengan
`static.cloudflareinsights.com/beacon.min.js`. HTML dari `curl` sempat
tidak menunjukkan beacon, tetapi Lighthouse masih mengamati unduhannya.
Pemilik memilih mempertahankan Cloudflare Web Analytics agar data RUM
homepage tetap tersedia. Tidak ada perubahan konfigurasi Cloudflare.

## Verifikasi setelah deploy — 15.14 WIB

PageSpeed mobile pemilik menggunakan Lighthouse 13.6.0, Moto G Power, Slow 4G,
dan Chromium 157. HTML produksi memuat `mission-poster-672-v1.webp` dari batch
PR #130. `main` lokal dan GitHub cocok di `2d2b9efb43036d2989e70807ac26c8c5c7dbaacd`.

| Metrik | 13.34 WIB | 15.14 WIB |
| --- | ---: | ---: |
| Performance | 88 | 89 |
| FCP | 1,0 dtk | 1,0 dtk |
| LCP | 3,8 dtk | 3,8 dtk |
| TBT | 40 ms | 0 ms |
| CLS | 0 | 0 |
| Speed Index | 3,4 dtk | 2,5 dtk |
| Estimasi peluang penghematan gambar | 958 KiB | 72 KiB |

Sisa peluang gambar terutama ornamen Gallery (40,5 KiB) dan poster Mission
(26,3 KiB). Lighthouse 13.6.0 yang dijalankan terpisah terhadap produksi,
dengan Chromium 158 dan simulasi mobile 412 × 823, menghasilkan skor 97 dan
LCP simulasi 2,52 detik. Elemen LCP adalah `.hero__description`. Trace asli
run tersebut mencatat byte pertama 437 ms dan jeda render 187 ms. Angka dari
trace asli dan simulasi memakai skala waktu berbeda.

Status batch poster `PASS` untuk verifikasi pascadeploy. Data mobile dari
[laporan yang dibagikan](https://pagespeed.web.dev/analysis/https-almustaqbal-sch-id/swwi8aa2kylkuuc9e1t670?form_factor=mobile)
mengonfirmasi `.hero__description` sebagai elemen LCP. LCP simulasi 3.752 ms.
Trace asli mencatat paint elemen pada 1.236 ms, terdiri dari 93 ms time to
first byte dan 1.143 ms element render delay menurut panel LCP breakdown.
FCP trace terjadi pada 1.113 ms, sekitar 123 ms sebelum LCP.

Di trace yang sama, CSS utama selesai pada 946 ms dan Inter preload selesai
pada 950 ms. Audit CSS memperkirakan penghematan LCP 100 ms. Font sudah
menggunakan `font-display: swap`. Permintaan `/cdn-cgi/rum` dimulai pada
1.773 ms, 537 ms setelah LCP trace. Durasi tersebut tidak dapat langsung
dikurangkan dari LCP simulasi. Penyebab spesifik selisih antara trace dan
simulasi belum terisolasi.

Uji browser terpisah memakai snapshot HTML yang sama, Chromium mobile
412 × 823, pembatasan CPU 4× dan jaringan CDP 150 ms / 200 kB/dtk.
Median LCP tiga run dengan CSS eksternal 1.380 ms dan dengan CSS inline
320 ms. Ketiga run pada tiap varian memilih paragraf Hero. HTML disuplai
dari fixture lokal, sehingga penambahan byte CSS inline tidak melewati
jaringan. Uji ini menunjukkan sensitivitas pada permintaan CSS yang
memblokir paint. Besarnya efek di produksi belum diukur. Kandidat berikutnya
memakai HTML gzip yang dikirim melalui server HTTP lokal, dengan jaringan
dan CPU yang sama serta cache CSS aktif. Median tiga run per varian:

| Profil | CSS eksternal | CSS inline |
| --- | ---: | ---: |
| LCP, kunjungan pertama | 1.112 ms | 880 ms |
| LCP, kunjungan ulang | 340 ms | 300 ms |
| HTML gzip | 16.198 B | 31.858 B |
| CSS eksternal, transfer kunjungan ulang | 0 B | 0 B |

Blueprint batch ini memindahkan pengiriman satu bundle CSS homepage yang
sudah dibangun Vite ke dalam head, dengan nonce dari middleware yang sama.
Mode HMR tetap memakai tag Vite. Susunan aturan CSS, semantic DOM, enam
tier, tiga locale, no-JS, dan Cloudflare RUM tetap mengikuti implementasi
aktif. Kunjungan ulang membawa tambahan 15.660 B HTML gzip pada fixture
ini. Pembatalan cukup mengembalikan tag CSS eksternal homepage. Performa
produksi perlu diukur ulang dengan PageSpeed Mobile setelah deploy.

Cakupan pembuktian implementasi (#131) memakai build aplikasi dan salinan
SQLite untuk browser. Suite PHP mencatat 280 lulus dan 1 dilewati. Chromium
menguji Hero, layout, keyboard, fallback jika JS gagal, dan no-JS. Dua
assertion lama mencari atribut Stories `data-stories-demo` yang sudah tidak
ada di main. Salinan uji sementara mengganti selector itu ke
`data-stories-feature` dan keempat uji Landing lulus. WebKitGTK 2.54.3
memverifikasi 18 kombinasi enam tier dan tiga locale dengan CSP aktif,
aturan inline efektif, font termuat, arah teks benar, dan tanpa unduhan CSS
eksternal. Bukti WebKitGTK memakai emulasi desktop Linux.
