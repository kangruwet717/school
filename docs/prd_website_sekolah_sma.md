# Product Requirements Document (PRD)
# Website Sekolah SMA

## 1. Ringkasan Produk

Website ini adalah platform resmi sekolah tingkat SMA yang berfungsi sebagai pusat informasi, publikasi, branding sekolah, komunikasi dengan masyarakat, serta media pengelolaan konten sekolah secara mandiri melalui admin panel.

Konsep utama website menggabungkan dua referensi:

1. **SMAN 1 Yogyakarta** sebagai referensi struktur konten yang lengkap dan informatif.
2. **SMP Labschool Jakarta** sebagai referensi gaya desain modern, bersih, rapi, komunikatif, dan mudah digunakan.

Website akan dibangun dengan pendekatan modern namun tetap realistis untuk kebutuhan sekolah, sehingga mudah dikelola oleh operator/admin sekolah tanpa harus memahami kode pemrograman.

---

## 2. Tujuan Produk

### 2.1 Tujuan Utama

Membangun website resmi SMA yang profesional, informatif, modern, mudah dikelola, dan dapat menjadi pusat informasi utama bagi siswa, orang tua, calon peserta didik, alumni, guru, tenaga kependidikan, dan masyarakat umum.

### 2.2 Tujuan Bisnis/Institusi

- Meningkatkan citra dan kredibilitas sekolah.
- Menyediakan informasi resmi yang mudah diakses.
- Mendukung proses publikasi berita, pengumuman, agenda, prestasi, dan informasi PPDB.
- Mempermudah calon siswa dan orang tua dalam memahami profil sekolah.
- Mengurangi ketergantungan pada media sosial sebagai satu-satunya kanal informasi.
- Memberikan admin panel agar operator sekolah dapat mengelola konten secara mandiri.

### 2.3 Tujuan Pengguna

Pengguna website harus dapat:

- Mengetahui profil sekolah dengan cepat.
- Melihat berita dan pengumuman terbaru.
- Mengakses informasi PPDB.
- Melihat data guru, prestasi, ekstrakurikuler, fasilitas, dan galeri.
- Menghubungi sekolah melalui form kontak, WhatsApp, email, telepon, dan peta lokasi.
- Mengunduh dokumen penting seperti brosur, formulir, jadwal, atau surat edaran.

---

## 3. Target Pengguna

### 3.1 Pengguna Publik

1. **Calon siswa**
   - Mencari informasi tentang profil sekolah, jurusan/program, prestasi, fasilitas, ekstrakurikuler, dan PPDB.

2. **Orang tua/wali siswa**
   - Mencari informasi resmi, pengumuman, jadwal, kontak sekolah, dan aktivitas sekolah.

3. **Siswa aktif**
   - Mengakses pengumuman, agenda, file unduhan, berita, dan informasi kegiatan.

4. **Guru dan tenaga kependidikan**
   - Mengakses informasi internal yang bersifat publik, jadwal kegiatan, berita, dan pengumuman.

5. **Alumni**
   - Melihat informasi alumni, kegiatan sekolah, dan kanal komunikasi alumni.

6. **Masyarakat umum**
   - Mengetahui profil sekolah, prestasi, dan informasi kelembagaan.

### 3.2 Pengguna Internal/Admin

1. **Super Admin**
   - Mengelola seluruh sistem, user admin, konfigurasi website, konten, dan pengaturan umum.

2. **Admin Konten/Operator Sekolah**
   - Mengelola berita, pengumuman, agenda, galeri, guru, prestasi, file unduhan, dan halaman statis.

3. **Admin PPDB**
   - Mengelola informasi PPDB, jadwal, file, dan formulir kontak terkait penerimaan siswa baru.

---

## 4. Konsep Produk

### 4.1 Referensi Struktur Konten

Mengacu pada pola website sekolah yang lengkap seperti SMAN 1 Yogyakarta, website harus memiliki struktur informasi yang kaya dan terorganisir.

Konten utama mencakup:

- Profil sekolah
- Sejarah
- Visi dan misi
- Sambutan kepala sekolah
- Struktur organisasi
- Guru dan tenaga kependidikan
- Sarana dan prasarana
- Berita sekolah
- Pengumuman
- Agenda kegiatan
- Prestasi
- Ekstrakurikuler
- PPDB
- Galeri
- Download dokumen
- Alumni
- Kontak

### 4.2 Referensi Gaya Desain

Mengacu pada gaya modern seperti SMP Labschool Jakarta, website harus memiliki tampilan:

- Bersih dan profesional
- Banyak ruang kosong/whitespace
- Navigasi sederhana dan jelas
- Tipografi mudah dibaca
- Warna konsisten sesuai identitas sekolah
- CTA yang jelas, terutama untuk PPDB, WhatsApp, dan kontak
- Layout responsif untuk desktop, tablet, dan mobile
- Komponen visual modern seperti card, hero section, statistik, highlight prestasi, dan galeri interaktif

---

## 5. Rekomendasi Stack Teknologi

### 5.1 Stack Utama

Website direkomendasikan menggunakan:

- **Backend:** Laravel
- **Admin Panel:** Filament
- **Database:** MySQL/MariaDB
- **Frontend:** Laravel Blade + Livewire
- **Styling:** Tailwind CSS
- **Interaktivitas ringan:** Alpine.js
- **Media Upload:** Laravel Storage
- **Email/Form:** Laravel Mail atau simpan pesan ke database
- **Backup:** Spatie Laravel Backup
- **SEO:** Meta tag custom atau package SEO Laravel

### 5.2 Alasan Pemilihan Stack

Laravel + Filament sangat cocok untuk website sekolah karena:

- Mudah dibuatkan admin panel.
- Cocok untuk konten dinamis seperti berita, pengumuman, guru, galeri, prestasi, agenda, dan PPDB.
- Lebih mudah dihosting di Indonesia.
- Lebih mudah dikelola oleh operator non-teknis.
- Struktur sistem rapi dan mudah dikembangkan.
- Cocok untuk pengembangan fitur custom di masa depan.

---

## 6. Scope Produk

### 6.1 In Scope

Fitur yang termasuk dalam versi awal:

1. Website publik responsif.
2. Admin panel berbasis Filament.
3. Manajemen berita.
4. Manajemen pengumuman.
5. Manajemen agenda.
6. Manajemen halaman profil sekolah.
7. Manajemen guru dan tenaga kependidikan.
8. Manajemen prestasi.
9. Manajemen ekstrakurikuler.
10. Manajemen galeri.
11. Manajemen file unduhan.
12. Halaman PPDB.
13. Halaman kontak.
14. Form kontak.
15. Integrasi WhatsApp.
16. Integrasi Google Maps embed.
17. SEO dasar.
18. Role admin dasar.
19. Upload gambar dan file.
20. Dashboard admin ringkas.

### 6.2 Out of Scope untuk Versi Awal

Fitur berikut tidak wajib ada pada versi awal, tetapi bisa masuk roadmap:

1. E-learning.
2. Login siswa.
3. Login orang tua.
4. Sistem pembayaran.
5. Sistem akademik/nilai.
6. Absensi online.
7. Integrasi Dapodik.
8. Aplikasi mobile.
9. Chatbot AI.
10. Sistem PPDB full online dengan seleksi otomatis.
11. Forum alumni.
12. Portal internal guru.

---

## 7. Struktur Informasi Website

## 7.1 Sitemap Utama

### Beranda

- Hero section
- Highlight profil sekolah
- Statistik sekolah
- Berita terbaru
- Pengumuman terbaru
- Agenda terdekat
- Prestasi unggulan
- Ekstrakurikuler pilihan
- Galeri singkat
- CTA PPDB
- CTA kontak/WhatsApp

### Profil

- Sambutan Kepala Sekolah
- Sejarah Sekolah
- Visi dan Misi
- Tujuan Sekolah
- Struktur Organisasi
- Identitas Sekolah
- Akreditasi

### Akademik

- Kurikulum
- Program Pembelajaran
- Kalender Akademik
- Jadwal Pelajaran atau Informasi Akademik
- Tenaga Pendidik

### Kesiswaan

- Ekstrakurikuler
- Prestasi Siswa
- Organisasi Siswa
- Tata Tertib
- Bimbingan Konseling

### Fasilitas

- Laboratorium
- Perpustakaan
- Ruang Kelas
- Lapangan/Olahraga
- Aula
- Masjid/Mushola
- UKS
- Fasilitas Digital

### Informasi

- Berita
- Pengumuman
- Agenda
- Download

### PPDB

- Informasi PPDB
- Jadwal PPDB
- Syarat Pendaftaran
- Alur Pendaftaran
- Brosur PPDB
- FAQ PPDB
- Kontak Panitia PPDB

### Galeri

- Foto Kegiatan
- Video Kegiatan

### Alumni

- Informasi Alumni
- Kegiatan Alumni
- Form Pendataan Alumni

### Kontak

- Alamat sekolah
- Nomor telepon
- Email
- WhatsApp
- Jam operasional
- Form kontak
- Google Maps
- Media sosial

---

## 8. Detail Fitur Website Publik

## 8.1 Beranda

### Deskripsi

Halaman utama yang menampilkan identitas sekolah, informasi penting, dan pintasan ke halaman utama.

### Komponen

1. **Top Bar**
   - Email sekolah
   - Nomor telepon
   - Link media sosial

2. **Header/Navbar**
   - Logo sekolah
   - Nama sekolah
   - Menu utama
   - Tombol PPDB
   - Tombol WhatsApp atau Kontak

3. **Hero Section**
   - Foto utama sekolah atau siswa
   - Headline singkat
   - Subheadline
   - Tombol utama: “Lihat Profil”
   - Tombol kedua: “Informasi PPDB”

4. **Profil Singkat**
   - Ringkasan sekolah
   - Foto kepala sekolah atau gedung sekolah
   - Link ke halaman profil lengkap

5. **Statistik Sekolah**
   - Jumlah siswa
   - Jumlah guru
   - Jumlah prestasi
   - Jumlah ekstrakurikuler
   - Tahun berdiri

6. **Berita Terbaru**
   - 3 sampai 6 berita terbaru
   - Card berisi gambar, tanggal, judul, ringkasan, dan tombol baca selengkapnya

7. **Pengumuman Terbaru**
   - Daftar pengumuman ringkas
   - Tanggal publikasi
   - Label kategori

8. **Agenda Terdekat**
   - Jadwal kegiatan sekolah
   - Tanggal, waktu, lokasi

9. **Prestasi Unggulan**
   - Prestasi siswa/sekolah terbaru
   - Bisa ditampilkan dalam bentuk card atau slider

10. **Ekstrakurikuler**
   - Beberapa ekskul unggulan
   - Ikon/gambar
   - Ringkasan singkat

11. **Galeri Singkat**
   - Grid foto kegiatan
   - Link menuju halaman galeri

12. **CTA PPDB**
   - Banner ajakan mendaftar
   - Tombol “Lihat Informasi PPDB”

13. **Footer**
   - Logo sekolah
   - Alamat
   - Kontak
   - Link cepat
   - Media sosial
   - Copyright

### Acceptance Criteria

- Beranda dapat diakses dengan cepat.
- Tampilan responsif di desktop dan mobile.
- Berita, pengumuman, agenda, dan prestasi diambil dari database.
- CTA PPDB terlihat jelas.
- Navigasi utama mudah digunakan.

---

## 8.2 Halaman Profil Sekolah

### Deskripsi

Menampilkan informasi resmi tentang identitas dan sejarah sekolah.

### Konten

- Sambutan kepala sekolah
- Sejarah sekolah
- Visi
- Misi
- Tujuan sekolah
- Identitas sekolah
- Akreditasi
- Struktur organisasi

### Acceptance Criteria

- Konten dapat dikelola dari admin panel.
- Halaman mudah dibaca.
- Setiap subbagian dapat memiliki gambar pendukung.
- Layout tidak terlalu padat.

---

## 8.3 Halaman Guru dan Tenaga Kependidikan

### Deskripsi

Menampilkan daftar guru dan staf sekolah.

### Data yang Ditampilkan

- Foto
- Nama
- Jabatan
- Mata pelajaran/bidang
- Pendidikan terakhir
- Email opsional

### Fitur

- Filter berdasarkan kategori: Guru, Staf, Pimpinan.
- Search nama guru.
- Detail profil guru opsional.

### Acceptance Criteria

- Admin dapat menambah, mengubah, menghapus, dan mengurutkan data guru.
- Foto guru dapat diupload.
- Data tampil rapi dalam bentuk card.
- Mobile friendly.

---

## 8.4 Halaman Berita

### Deskripsi

Menampilkan artikel, kegiatan, dan publikasi sekolah.

### Fitur

- Daftar berita
- Detail berita
- Kategori berita
- Pencarian berita
- Pagination
- Share ke media sosial
- Related posts

### Data Berita

- Judul
- Slug URL
- Gambar utama
- Ringkasan
- Isi berita
- Kategori
- Tag
- Penulis
- Tanggal publikasi
- Status publikasi
- Meta title
- Meta description

### Acceptance Criteria

- Admin dapat membuat draft dan publish berita.
- URL berita SEO-friendly.
- Gambar utama tampil proporsional.
- Berita terbaru tampil di beranda.

---

## 8.5 Halaman Pengumuman

### Deskripsi

Menampilkan informasi resmi seperti surat edaran, jadwal, info ujian, info libur, dan pengumuman penting lainnya.

### Fitur

- Daftar pengumuman
- Detail pengumuman
- Label penting/urgent
- Lampiran file
- Filter kategori

### Acceptance Criteria

- Pengumuman penting dapat diprioritaskan.
- Lampiran PDF/DOC dapat diupload.
- Pengumuman terbaru tampil di beranda.

---

## 8.6 Halaman Agenda

### Deskripsi

Menampilkan jadwal kegiatan sekolah.

### Data Agenda

- Nama agenda
- Tanggal mulai
- Tanggal selesai
- Waktu
- Lokasi
- Deskripsi
- Status agenda

### Fitur

- Daftar agenda
- Agenda terdekat
- Agenda lampau
- Kalender sederhana opsional

### Acceptance Criteria

- Agenda dapat ditambahkan dari admin.
- Agenda terdekat tampil di beranda.
- Agenda yang sudah lewat tetap bisa dilihat di arsip.

---

## 8.7 Halaman Prestasi

### Deskripsi

Menampilkan pencapaian siswa, guru, dan sekolah.

### Data Prestasi

- Judul prestasi
- Nama penerima prestasi
- Tingkat: sekolah/kota/provinsi/nasional/internasional
- Kategori
- Tanggal
- Deskripsi
- Foto

### Fitur

- Filter berdasarkan tingkat prestasi
- Filter berdasarkan tahun
- Detail prestasi

### Acceptance Criteria

- Prestasi dapat dikelola dari admin.
- Prestasi unggulan bisa ditampilkan di beranda.
- Data tampil menarik dan kredibel.

---

## 8.8 Halaman Ekstrakurikuler

### Deskripsi

Menampilkan daftar kegiatan ekstrakurikuler sekolah.

### Data Ekstrakurikuler

- Nama ekskul
- Deskripsi
- Pembina
- Jadwal latihan
- Lokasi
- Foto
- Kontak opsional

### Acceptance Criteria

- Ekskul tampil dalam bentuk card/grid.
- Admin dapat mengelola data ekskul.
- Ekskul unggulan dapat ditampilkan di beranda.

---

## 8.9 Halaman Fasilitas

### Deskripsi

Menampilkan sarana dan prasarana sekolah.

### Data Fasilitas

- Nama fasilitas
- Deskripsi
- Foto
- Kategori fasilitas

### Acceptance Criteria

- Fasilitas dapat dikelompokkan berdasarkan kategori.
- Foto fasilitas tampil menarik.
- Halaman mendukung branding sekolah.

---

## 8.10 Halaman Galeri

### Deskripsi

Menampilkan dokumentasi kegiatan sekolah dalam bentuk foto dan video.

### Fitur

- Album galeri
- Grid foto
- Lightbox preview
- Video embed YouTube opsional
- Filter kategori album

### Acceptance Criteria

- Admin dapat membuat album.
- Admin dapat upload banyak foto.
- Foto terkompresi agar website tetap cepat.

---

## 8.11 Halaman PPDB

### Deskripsi

Halaman khusus untuk informasi Penerimaan Peserta Didik Baru.

### Konten PPDB

- Headline PPDB
- Deskripsi singkat
- Jadwal PPDB
- Syarat pendaftaran
- Alur pendaftaran
- Dokumen yang perlu disiapkan
- Brosur PPDB
- FAQ PPDB
- Kontak panitia PPDB
- Tombol WhatsApp panitia
- Tombol download brosur

### Fitur Opsional

- Form minat pendaftaran
- Data calon siswa masuk ke admin panel
- Export data ke Excel/CSV

### Acceptance Criteria

- Informasi PPDB mudah ditemukan dari beranda.
- Tombol CTA PPDB terlihat jelas.
- Admin dapat memperbarui informasi PPDB setiap tahun.
- Dokumen PPDB dapat diupload dan diunduh.

---

## 8.12 Halaman Download

### Deskripsi

Pusat unduhan dokumen resmi sekolah.

### Data File

- Judul file
- Kategori
- Deskripsi
- File upload
- Tanggal upload
- Jumlah download opsional

### Contoh File

- Brosur PPDB
- Kalender akademik
- Jadwal ujian
- Formulir
- Surat edaran
- Tata tertib

### Acceptance Criteria

- File dapat diupload dari admin.
- File dapat dikategorikan.
- Pengguna dapat mengunduh file dengan mudah.

---

## 8.13 Halaman Alumni

### Deskripsi

Halaman untuk informasi dan pendataan alumni.

### Fitur

- Informasi alumni
- Kegiatan alumni
- Form pendataan alumni
- Berita alumni opsional

### Data Form Alumni

- Nama lengkap
- Tahun lulus
- Jurusan/kelas
- Email
- Nomor WhatsApp
- Pekerjaan/kuliah saat ini
- Pesan

### Acceptance Criteria

- Alumni dapat mengirim data melalui form.
- Admin dapat melihat data alumni dari dashboard.
- Data alumni tidak ditampilkan publik tanpa persetujuan.

---

## 8.14 Halaman Kontak

### Deskripsi

Halaman kontak modern yang terinspirasi dari gaya SMP Labschool Jakarta.

### Komponen

1. **Informasi kontak utama**
   - Alamat sekolah
   - Nomor telepon
   - Email
   - WhatsApp
   - Jam operasional

2. **Form kontak**
   - Nama
   - Email
   - Nomor HP
   - Subjek
   - Pesan

3. **Google Maps**
   - Embed lokasi sekolah

4. **CTA kunjungan sekolah**
   - Ajakan untuk menghubungi sekolah atau bertanya melalui WhatsApp

5. **Media sosial**
   - Instagram
   - YouTube
   - Facebook/TikTok opsional

### Acceptance Criteria

- Form kontak tersimpan di database atau terkirim ke email sekolah.
- Tombol WhatsApp langsung membuka chat.
- Peta lokasi tampil responsif.
- Validasi form berjalan dengan baik.

---

# 9. Admin Panel

## 9.1 Deskripsi

Admin panel digunakan oleh operator sekolah untuk mengelola seluruh konten website tanpa perlu mengubah kode.

Admin panel dibangun menggunakan **Filament**.

## 9.2 Role dan Permission

### Super Admin

- Mengelola semua data.
- Mengelola user admin.
- Mengatur konfigurasi website.
- Mengakses semua modul.

### Admin Konten

- Mengelola berita.
- Mengelola pengumuman.
- Mengelola agenda.
- Mengelola galeri.
- Mengelola prestasi.
- Mengelola file download.

### Admin PPDB

- Mengelola halaman PPDB.
- Mengelola data form minat PPDB.
- Mengelola dokumen PPDB.

## 9.3 Modul Admin

### Dashboard

Menampilkan ringkasan:

- Jumlah berita
- Jumlah pengumuman
- Jumlah agenda
- Jumlah pesan kontak
- Jumlah data alumni
- Jumlah file download
- Berita terbaru
- Pesan terbaru

### Manajemen Berita

Fitur:

- Tambah berita
- Edit berita
- Hapus berita
- Draft/publish
- Upload gambar utama
- Kategori dan tag
- SEO meta

### Manajemen Pengumuman

Fitur:

- Tambah pengumuman
- Edit pengumuman
- Upload lampiran
- Tandai sebagai penting
- Publish/unpublish

### Manajemen Agenda

Fitur:

- Tambah agenda
- Edit agenda
- Atur tanggal dan waktu
- Lokasi agenda
- Status agenda

### Manajemen Guru/Staf

Fitur:

- Tambah data guru/staf
- Upload foto
- Kategori jabatan
- Urutan tampil
- Aktif/nonaktif

### Manajemen Prestasi

Fitur:

- Tambah prestasi
- Edit prestasi
- Filter tingkat prestasi
- Upload foto
- Tandai sebagai unggulan

### Manajemen Ekstrakurikuler

Fitur:

- Tambah ekskul
- Edit ekskul
- Pembina
- Jadwal
- Foto
- Status aktif

### Manajemen Galeri

Fitur:

- Buat album
- Upload banyak foto
- Edit album
- Hapus foto
- Kategori galeri

### Manajemen Download

Fitur:

- Upload file
- Kategori file
- Deskripsi file
- Publish/unpublish

### Manajemen PPDB

Fitur:

- Edit konten PPDB
- Tambah jadwal PPDB
- Tambah syarat
- Tambah alur pendaftaran
- Upload brosur
- Kelola FAQ
- Kelola kontak panitia

### Manajemen Kontak

Fitur:

- Lihat pesan masuk
- Tandai sudah dibaca
- Hapus pesan
- Export opsional

### Pengaturan Website

Fitur:

- Nama sekolah
- Logo
- Favicon
- Alamat
- Telepon
- Email
- WhatsApp
- Jam operasional
- Link media sosial
- Google Maps embed
- Warna utama website
- Meta title default
- Meta description default

---

# 10. Model Data Utama

## 10.1 Users

- id
- name
- email
- password
- role
- status
- created_at
- updated_at

## 10.2 Posts/Berita

- id
- title
- slug
- excerpt
- content
- featured_image
- category_id
- author_id
- status
- published_at
- meta_title
- meta_description
- created_at
- updated_at

## 10.3 Categories

- id
- name
- slug
- type
- created_at
- updated_at

## 10.4 Announcements

- id
- title
- slug
- content
- attachment
- is_important
- status
- published_at
- created_at
- updated_at

## 10.5 Events/Agenda

- id
- title
- slug
- description
- start_date
- end_date
- start_time
- end_time
- location
- status
- created_at
- updated_at

## 10.6 Teachers

- id
- name
- photo
- position
- subject
- education
- email
- category
- sort_order
- status
- created_at
- updated_at

## 10.7 Achievements

- id
- title
- slug
- recipient_name
- level
- category
- achievement_date
- description
- photo
- is_featured
- created_at
- updated_at

## 10.8 Extracurriculars

- id
- name
- slug
- description
- coach_name
- schedule
- location
- photo
- is_featured
- status
- created_at
- updated_at

## 10.9 Facilities

- id
- name
- slug
- description
- photo
- category
- sort_order
- status
- created_at
- updated_at

## 10.10 Gallery Albums

- id
- title
- slug
- description
- cover_image
- category
- published_at
- created_at
- updated_at

## 10.11 Gallery Photos

- id
- album_id
- image
- caption
- sort_order
- created_at
- updated_at

## 10.12 Downloads

- id
- title
- slug
- description
- file
- category
- download_count
- status
- created_at
- updated_at

## 10.13 Contact Messages

- id
- name
- email
- phone
- subject
- message
- status
- created_at
- updated_at

## 10.14 Alumni Submissions

- id
- name
- graduation_year
- class_name
- email
- phone
- current_activity
- message
- status
- created_at
- updated_at

## 10.15 Site Settings

- id
- key
- value
- created_at
- updated_at

---

# 11. Kebutuhan Desain UI/UX

## 11.1 Prinsip Desain

- Modern
- Bersih
- Profesional
- Mudah dibaca
- Tidak terlalu ramai
- Ramah mobile
- Konsisten dengan identitas sekolah
- CTA jelas
- Konten mudah ditemukan

## 11.2 Warna

Warna menyesuaikan identitas sekolah. Rekomendasi umum:

- Warna utama: biru tua, hijau, merah marun, atau warna resmi sekolah.
- Warna sekunder: kuning emas, biru muda, hijau muda, atau warna aksen.
- Background: putih atau abu-abu sangat muda.
- Teks utama: hitam/abu gelap.
- Teks sekunder: abu-abu.

## 11.3 Tipografi

Rekomendasi font:

- Heading: Poppins, Plus Jakarta Sans, atau Inter.
- Body: Inter, Open Sans, atau Source Sans 3.

Kriteria:

- Mudah dibaca.
- Tidak terlalu dekoratif.
- Konsisten di semua halaman.

## 11.4 Komponen UI

Komponen utama:

- Navbar sticky
- Dropdown menu
- Hero banner
- Card berita
- Card guru
- Card prestasi
- Card ekskul
- Badge kategori
- Breadcrumb
- Pagination
- Search box
- Filter
- CTA banner
- Footer lengkap
- Floating WhatsApp button
- Back to top button opsional

## 11.5 Responsiveness

Website harus optimal untuk:

- Mobile: 360px ke atas
- Tablet: 768px ke atas
- Laptop: 1024px ke atas
- Desktop besar: 1280px ke atas

### Mobile Requirements

- Navbar berubah menjadi hamburger menu.
- CTA tetap mudah diakses.
- Card menjadi satu kolom.
- Gambar tidak terpotong berlebihan.
- Font tetap nyaman dibaca.

---

# 12. SEO Requirements

## 12.1 SEO Dasar

Setiap halaman harus memiliki:

- Title tag
- Meta description
- URL SEO-friendly
- Heading hierarchy yang benar
- Alt text gambar
- Open Graph image
- Sitemap XML
- Robots.txt

## 12.2 Struktur URL

Contoh struktur URL:

- `/`
- `/profil/sejarah`
- `/profil/visi-misi`
- `/berita`
- `/berita/judul-berita`
- `/pengumuman`
- `/agenda`
- `/guru-staf`
- `/prestasi`
- `/ekstrakurikuler`
- `/fasilitas`
- `/galeri`
- `/ppdb`
- `/download`
- `/alumni`
- `/kontak`

## 12.3 SEO Konten Dinamis

Untuk berita, pengumuman, prestasi, dan halaman dinamis, admin dapat mengisi:

- Meta title
- Meta description
- Slug
- Featured image

Jika tidak diisi, sistem membuat default otomatis dari judul dan ringkasan.

---

# 13. Performance Requirements

## 13.1 Target Performa

- Website dapat dimuat cepat di jaringan mobile.
- Gambar harus dikompresi.
- CSS dan JS seminimal mungkin.
- Halaman utama tidak boleh terlalu berat.
- Menggunakan lazy loading untuk gambar.

## 13.2 Optimasi

- Image compression saat upload.
- Responsive images.
- Cache halaman publik.
- Query database dioptimalkan.
- Pagination untuk daftar konten.
- CDN opsional untuk aset statis.

## 13.3 Target Teknis

- Largest Contentful Paint ideal di bawah 2,5 detik.
- Cumulative Layout Shift rendah.
- Website tetap nyaman digunakan di koneksi 4G.

---

# 14. Security Requirements

## 14.1 Keamanan Admin

- Login admin wajib menggunakan email dan password.
- Password di-hash.
- Role-based access control.
- Proteksi CSRF.
- Validasi input.
- Upload file dibatasi berdasarkan tipe dan ukuran.
- Admin URL tidak mudah ditebak jika diperlukan.

## 14.2 Keamanan Form

- Validasi server-side.
- Anti-spam menggunakan honeypot atau captcha.
- Rate limiting untuk form kontak.
- Sanitasi input.

## 14.3 Keamanan File Upload

- Hanya menerima file tertentu: JPG, PNG, WEBP, PDF, DOC, DOCX, XLS, XLSX.
- Batas ukuran file.
- Rename file otomatis.
- Tidak mengizinkan upload file executable.

## 14.4 Backup

- Backup database berkala.
- Backup file upload berkala.
- Retensi backup minimal 7 sampai 30 hari.

---

# 15. Accessibility Requirements

Website harus memperhatikan aksesibilitas dasar:

- Kontras warna cukup.
- Teks dapat dibaca dengan jelas.
- Gambar memiliki alt text.
- Tombol memiliki label jelas.
- Navigasi dapat digunakan dengan keyboard.
- Form memiliki label.
- Error form ditampilkan dengan jelas.

---

# 16. Analytics dan Monitoring

## 16.1 Analytics

Website dapat diintegrasikan dengan:

- Google Analytics
- Google Search Console
- Meta Pixel opsional untuk kampanye PPDB

## 16.2 Data yang Dipantau

- Jumlah pengunjung
- Halaman paling banyak dikunjungi
- Sumber trafik
- Perangkat pengguna
- Kata kunci pencarian
- Klik tombol WhatsApp
- Kunjungan halaman PPDB

---

# 17. Kebutuhan Konten

## 17.1 Konten Awal yang Perlu Disiapkan Sekolah

1. Logo sekolah resolusi tinggi.
2. Foto gedung sekolah.
3. Foto kegiatan siswa.
4. Foto kepala sekolah.
5. Sambutan kepala sekolah.
6. Sejarah sekolah.
7. Visi dan misi.
8. Struktur organisasi.
9. Data guru dan staf.
10. Data fasilitas.
11. Data ekstrakurikuler.
12. Data prestasi.
13. Berita awal minimal 6 artikel.
14. Pengumuman awal minimal 3 item.
15. Agenda awal minimal 3 item.
16. Informasi PPDB terbaru.
17. Brosur PPDB.
18. Alamat, email, telepon, WhatsApp, dan media sosial.

## 17.2 Standar Penulisan Konten

- Bahasa formal namun mudah dipahami.
- Judul singkat dan jelas.
- Paragraf tidak terlalu panjang.
- Gunakan foto berkualitas baik.
- Hindari informasi yang sudah kedaluwarsa.
- Cantumkan tanggal pada berita dan pengumuman.

---

# 18. User Journey

## 18.1 Calon Siswa Mencari Informasi PPDB

1. Masuk ke beranda.
2. Melihat CTA “Informasi PPDB”.
3. Klik halaman PPDB.
4. Membaca syarat dan alur pendaftaran.
5. Mengunduh brosur.
6. Menghubungi panitia via WhatsApp.

## 18.2 Orang Tua Mencari Pengumuman

1. Masuk ke website.
2. Klik menu “Pengumuman”.
3. Mencari pengumuman terbaru.
4. Membuka detail pengumuman.
5. Mengunduh lampiran jika tersedia.

## 18.3 Admin Mengunggah Berita

1. Login ke admin panel.
2. Masuk ke menu Berita.
3. Klik tambah berita.
4. Isi judul, gambar, ringkasan, isi, kategori, dan status.
5. Klik publish.
6. Berita muncul di halaman berita dan beranda.

## 18.4 Alumni Mengisi Form Alumni

1. Masuk ke halaman Alumni.
2. Membaca informasi alumni.
3. Mengisi form pendataan alumni.
4. Submit form.
5. Admin menerima data di dashboard.

---

# 19. Acceptance Criteria Global

Website dianggap berhasil jika:

- Semua halaman utama dapat diakses.
- Website responsif di desktop dan mobile.
- Admin dapat login dan mengelola konten utama.
- Berita, pengumuman, agenda, prestasi, guru, galeri, dan download dapat dikelola dari admin panel.
- Form kontak berjalan dan tersimpan/terkirim.
- Tombol WhatsApp aktif.
- Google Maps tampil di halaman kontak.
- SEO dasar tersedia.
- Website memiliki performa yang layak.
- Tidak ada error kritis pada fitur utama.
- Konten dapat diperbarui tanpa bantuan developer.

---

# 20. Prioritas Pengembangan

## Phase 1: MVP

Fitur wajib:

- Beranda
- Profil sekolah
- Berita
- Pengumuman
- Agenda
- Guru dan staf
- Prestasi
- Ekstrakurikuler
- Galeri
- PPDB
- Download
- Kontak
- Admin panel
- Pengaturan website

## Phase 2: Enhancement

Fitur tambahan:

- Alumni
- Form alumni
- Kalender agenda lebih interaktif
- Statistik pengunjung dashboard
- SEO lanjutan
- Multi-user role lebih detail
- Export pesan/form

## Phase 3: Advanced

Fitur lanjutan:

- PPDB online sederhana
- Portal siswa/orang tua
- Integrasi email newsletter
- Integrasi WhatsApp API
- Notifikasi admin
- PWA ringan

---

# 21. Estimasi Modul Database dan Admin Resource

## 21.1 Resource Filament

Resource yang perlu dibuat:

1. UserResource
2. PostResource
3. CategoryResource
4. AnnouncementResource
5. EventResource
6. TeacherResource
7. AchievementResource
8. ExtracurricularResource
9. FacilityResource
10. GalleryAlbumResource
11. GalleryPhotoResource
12. DownloadResource
13. ContactMessageResource
14. AlumniSubmissionResource
15. PageResource
16. SiteSettingResource
17. PpdbSettingResource
18. FaqResource

## 21.2 Halaman Frontend Laravel

Controller/route frontend:

1. HomeController
2. ProfileController
3. PostController
4. AnnouncementController
5. EventController
6. TeacherController
7. AchievementController
8. ExtracurricularController
9. FacilityController
10. GalleryController
11. DownloadController
12. PpdbController
13. AlumniController
14. ContactController

---

# 22. Wireframe Konseptual

## 22.1 Beranda

Urutan section:

1. Top bar
2. Navbar
3. Hero banner
4. Profil singkat sekolah
5. Statistik sekolah
6. Berita terbaru
7. Pengumuman dan agenda
8. Prestasi unggulan
9. Ekstrakurikuler
10. Galeri
11. CTA PPDB
12. Kontak singkat
13. Footer

## 22.2 Halaman Kontak

Urutan section:

1. Hero kecil “Hubungi Kami”
2. Card kontak utama
3. Form kontak
4. Google Maps
5. CTA WhatsApp
6. Footer

## 22.3 Halaman PPDB

Urutan section:

1. Hero PPDB
2. Ringkasan informasi
3. Jadwal PPDB
4. Syarat pendaftaran
5. Alur pendaftaran
6. Download brosur
7. FAQ
8. Kontak panitia
9. CTA WhatsApp

---

# 23. Risiko dan Mitigasi

## 23.1 Risiko Konten Tidak Lengkap

### Risiko

Website sudah selesai tetapi konten sekolah belum siap.

### Mitigasi

- Siapkan checklist konten sejak awal.
- Gunakan placeholder sementara.
- Prioritaskan konten wajib untuk launching.

## 23.2 Risiko Admin Tidak Terbiasa

### Risiko

Operator sekolah kesulitan mengelola website.

### Mitigasi

- Gunakan admin panel sederhana.
- Buat dokumentasi penggunaan.
- Berikan training singkat.

## 23.3 Risiko Website Lambat

### Risiko

Banyak gambar galeri membuat website berat.

### Mitigasi

- Kompres gambar otomatis.
- Gunakan lazy loading.
- Batasi ukuran upload.
- Gunakan pagination.

## 23.4 Risiko Keamanan

### Risiko

Form spam, login brute force, upload file berbahaya.

### Mitigasi

- Gunakan rate limit.
- Validasi upload.
- Password kuat.
- Backup rutin.
- Update dependency berkala.

---

# 24. Definition of Done

Sebuah fitur dianggap selesai jika:

- Fitur sesuai requirement.
- Data dapat dibuat, dibaca, diubah, dan dihapus dari admin jika diperlukan.
- Tampilan frontend sesuai desain.
- Responsif di mobile dan desktop.
- Validasi form berjalan.
- Error handling tersedia.
- Tidak ada bug kritis.
- Sudah diuji oleh developer.
- Sudah dapat digunakan oleh admin/operator.

---

# 25. Rekomendasi Implementasi Teknis

## 25.1 Laravel Structure

Gunakan struktur yang rapi:

- Models untuk setiap entitas utama.
- Controllers untuk halaman publik.
- Filament Resources untuk admin.
- Policies untuk permission.
- Form Requests untuk validasi.
- Services jika logika mulai kompleks.
- Traits untuk upload/media reusable jika dibutuhkan.

## 25.2 Media Handling

Rekomendasi:

- Simpan gambar di `storage/app/public`.
- Buat symbolic link dengan `php artisan storage:link`.
- Kompres gambar saat upload.
- Gunakan format WEBP jika memungkinkan.
- Pisahkan folder berdasarkan modul, misalnya:
  - `posts/`
  - `teachers/`
  - `gallery/`
  - `downloads/`
  - `settings/`

## 25.3 Deployment

Rekomendasi minimal hosting:

- PHP versi modern sesuai Laravel yang digunakan.
- MySQL/MariaDB.
- SSL aktif.
- Cron job untuk scheduler.
- Storage cukup untuk galeri.
- Backup otomatis.

Pilihan hosting:

- VPS kecil untuk kontrol penuh.
- Shared hosting premium jika ingin lebih hemat.
- Panel seperti Plesk, cPanel, atau Laravel Forge jika memungkinkan.

---

# 26. Kesimpulan

Website SMA ini sebaiknya dibangun dengan pendekatan:

- **Struktur konten lengkap seperti SMAN 1 Yogyakarta.**
- **Gaya desain modern, bersih, dan komunikatif seperti SMP Labschool Jakarta.**
- **Stack Laravel + Filament + MySQL + Tailwind CSS** agar mudah dikembangkan, mudah dikelola, dan cocok untuk kebutuhan sekolah.

Hasil akhir yang diharapkan adalah website sekolah yang profesional, informatif, cepat, responsif, mudah dikelola admin, dan siap dikembangkan untuk kebutuhan lanjutan seperti PPDB online, portal siswa, dan alumni.

