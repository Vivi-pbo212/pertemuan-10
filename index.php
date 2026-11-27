<?php

declare(strict_types=1);

require_once __DIR__ . '/Siswa.php';
require_once __DIR__ . '/Kelas.php';

$kelas = new Kelas('TI-3B');

$siswa1 = new Siswa('24001', 'Andi');
$siswa2 = new Siswa('24002', 'Novy Astoty');

$kelas->tambahSiswa($siswa1);
$kelas->tambahSiswa($siswa2);

echo "Kelas: {$kelas->nama}\n";
echo "Jumlah Siswa: " . $kelas->jumlahSiswa() . "\n";
echo "Daftar Nama: " . implode(', ', $kelas->daftarNama()) . "\n";
