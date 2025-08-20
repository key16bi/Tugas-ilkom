<?php
// Array nama-nama hewan
$hewan = array("Kucing", "Anjing", "Kelinci", "Harimau", "Gajah");

// Array nama-nama buah
$buah = array("Apel", "Mangga", "Pisang", "Jeruk", "Semangka");

// Tampilkan data array
echo "<h3>Daftar Hewan:</h3>";
foreach ($hewan as $h) {
    echo "- " . $h . "<br>";
}

echo "<h3>Daftar Buah:</h3>";
foreach ($buah as $b) {
    echo "- " . $b . "<br>";
}
?>