<?php
$jumlah_bilangan = 0;
echo "Daftar bilangan kelipatan 6 antara 3 sampai dengan 127: <br>";

for ($i = 3; $i <= 127; $i++) {
    if ($i % 6 == 0) {
        echo $i . " "; 
        $jumlah_bilangan++; 
    }
}

echo "<br><br><b>Banyaknya bilangan yang ditemukan: " . $jumlah_bilangan . " bilangan</b>";
?>