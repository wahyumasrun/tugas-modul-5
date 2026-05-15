<?php
$total = 0;
echo "Proses Penjumlahan: <br />";

for ($i = 2; $i <= 50; $i++) {
    $total += $i;
    
    if ($i < 50) {
        echo $i . " + ";
    } else {
        echo $i; 
    }
}

echo "<br><br><b>Hasil penjumlahan bilangan 2 sampai dengan 50 adalah: " . $total . "</b>";
?>