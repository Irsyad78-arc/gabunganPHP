<?php
// Array siswa dari Kelas A dan Kelas B
$kelasA = ["Budi", "Siti"];
$kelasB = ["Andi", "Rina"];

// Menggabungkan kedua array menggunakan array_merge()
$gabungan = array_merge($kelasA, $kelasB);

// Menampilkan hasil
echo "<h3>Daftar Gabungan Siswa Kelas A dan B:</h3>";
echo "<ul>";
foreach ($gabungan as $siswa) {
    echo "<li>$siswa</li>";
}
echo "</ul>";
?>
