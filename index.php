<?php
// Jumlah uang asal (misal USD)
$usd = 50;

// Kurs USD ke Rupiah
$kurs = 15000;

// Rumus konversi
$rupiah = $usd * $kurs;

// Tampilkan hasil
echo "Jumlah USD: " . $usd . " USD<br>";
echo "Kurs: 1 USD = Rp " . $kurs . "<br>";
echo "Hasil konversi: Rp " . $rupiah;
?>