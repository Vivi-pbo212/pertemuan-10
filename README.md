# Pertemuan 10: UML Class Diagram dan Relasi Antarkelas

## Narasi Kebutuhan Sistem Akademik & Kelas
Sistem informasi akademik sederhana digunakan untuk mengelola data pengguna sekolah, pembagian kelas, serta pencatatan kehadiran atau penilaian pada kegiatan belajar mengajar. Setiap pengguna dalam sistem memiliki identitas dasar berupa nama dan nomor induk, namun dibedakan perannya menjadi Siswa dan Guru. Siswa memiliki nomor induk siswa (NIS) dan dapat ditempatkan ke dalam satu atau beberapa Kelas. Guru bertugas mengampu mata pelajaran dan mengelola daftar Siswa di Kelas yang dibinanya. Kelas menampung kumpulan objek Siswa melalui mekanisme agregasi, sehingga apabila suatu objek Kelas dihapus atau ditutup pada akhir semester, data objek Siswa tetap ada secara mandiri di dalam sistem. Selain itu, sistem menyediakan fitur pelaporan atau pencatatan yang mengimplementasikan antarmuka (interface) tertentu agar dapat digunakan secara konsisten oleh berbagai komponen akademik. Dengan pemodelan UML Class Diagram yang terstruktur, tim pengembang dapat menerjemahkan relasi antarclass ke kode PHP secara modular, mudah dipelihara, dan terukur.

## Noun Analysis (Kata Benda Kandidat Class & Atribut)
- **Pengguna** (`nama`, `email`) -> *superclass* (Generalisasi)
- **Siswa** (`nis`, `nama`) -> *subclass* dari `Pengguna`
- **Guru** (`nip`, `nama`) -> *subclass* dari `Pengguna`
- **Kelas** (`nama`, `daftarSiswa`) -> berelasi *agregasi* (`1` Kelas menampung `0..*` Siswa)
- **DapatDicetak** (`cetak(): string`) -> *interface* (Realisasi)
- **RekapKelas** -> mengimplementasikan `DapatDicetak` (Realisasi)

## Rancangan Diagram (Minimal 5 Class, 1 Generalisasi, 1 Realisasi, 1 Agregasi)
- **Generalisasi (`--|>`):** `Siswa` dan `Guru` mewarisi `Pengguna`
- **Realisasi (`..|>`):** `RekapKelas` mengimplementasikan interface `DapatDicetak`
- **Agregasi (`o--`):** `Kelas "1" o--- "0..*" Siswa` (`tambahSiswa(Siswa $s)`)
