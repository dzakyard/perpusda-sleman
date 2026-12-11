TUGAS PRAKTIKUM
UPLOAD DAN DOWNLOAD GAMBAR COVER BUKU

Project: perpusda-sleman

TUJUAN
Tambahkan fitur untuk mengunggah, menampilkan, mengganti, dan mengunduh gambar cover buku pada project Perpusda Sleman.

KETENTUAN

1. Tambahkan kolom nullable bernama `gambar_cover` pada tabel `bukus` melalui migration baru. Simpan path file pada kolom tersebut, bukan isi file dalam bentuk binary. Data buku lama harus tetap dapat ditampilkan meskipun belum memiliki cover.
2. Tambahkan dropdown Genre pada form tambah dan edit buku. Ambil pilihan dari tabel `genres`, wajibkan satu Genre untuk setiap Buku, validasi `genre_id` terhadap data Genre, dan tampilkan Genre yang sedang dipakai sebagai pilihan awal saat edit.
3. Tambahkan input gambar pada form tambah buku. Form harus mengirim file dengan benar. Cover wajib diunggah saat menambahkan buku baru.
4. Terima gambar JPEG/JPG, PNG, atau WebP dengan ukuran maksimum 2 MB. Validasi harus dilakukan di server.
5. Simpan file pada public storage di dalam folder `buku/cover`. Jangan menyimpan file menggunakan path absolut mesin.
6. Pada form edit, tampilkan cover yang tersimpan dan sediakan unggahan pengganti secara opsional. Jika tidak ada file baru, pertahankan cover lama. Jika cover diganti, hapus file lama setelah data baru berhasil disimpan.
7. Tampilkan cover pada kartu atau daftar buku. Untuk buku lama yang belum memiliki cover, tampilkan tampilan pengganti yang rapi.
8. Tambahkan tombol unduh cover. Unduhan harus mengirim file gambar sebagai attachment dengan nama file yang mudah dikenali berdasarkan judul buku. Jika file tidak ada atau path cover kosong, kembalikan respons 404.
9. Ikuti middleware autentikasi dan pola route yang sudah digunakan project. Pertahankan relasi satu Genre ke banyak Buku; tugas ini tidak mencakup CRUD Genre.

KRITERIA PENERIMAAN

- Migration dapat dijalankan dan data buku lama tetap dapat dibaca.
- Buku baru dapat disimpan bersama cover yang valid.
- Buku baru tersimpan dengan satu Genre yang valid; form edit menampilkan dan mempertahankan Genre terpilih kecuali diubah.
- File dengan tipe yang tidak didukung atau ukuran lebih dari 2 MB ditolak dengan pesan validasi.
- Edit buku tanpa unggahan baru mempertahankan cover; unggahan pengganti memperbarui cover dan membersihkan file lama.
- Daftar buku menampilkan cover atau tampilan pengganti untuk buku tanpa cover.
- Tombol unduh mengirim file cover yang benar; file yang hilang menghasilkan 404.
- Fitur buku dan relasi Genre yang sudah ada tetap berfungsi.

pengumpulan: <https://forms.gle/U9QvcpQtwHuHsGr77>
