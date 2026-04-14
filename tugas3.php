<?php 
// Data array makanan
$makanan = ['bubur', 'sate', 'rendang', 'nasi goreng', 'bakso'];

// 1. is_array() → cek apakah variabel adalah array
if (is_array($makanan)) {
    echo "Ini adalah array \n\n";
}

// 2. count() → menghitung jumlah isi array
$jumlah = count($makanan);
echo "Jumlah data: $jumlah \n\n";

// 3. sort() → mengurutkan array (A-Z)
sort($makanan);
echo "Setelah di-sort (A-Z): \n";
foreach ($makanan as $m) {
    echo "$m \n";
}

echo "\n";

// 4. shuffle() → mengacak isi array
shuffle($makanan);
echo "Setelah di-shuffle (acak): \n";
foreach ($makanan as $m) {
    echo "$m \n";
}
?>