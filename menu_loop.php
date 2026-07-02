<?php
while (true) {
    echo "\n1. Lihat  2. Tambah  3. Keluar\n";
    $pilih = readline("Pilih menu: ");
 
    if ($pilih == "1") {
        echo "Menampilkan data...\n";
    } elseif ($pilih == "2") {
        echo "Menambah data...\n";
    } elseif ($pilih == "3") {
        echo "Sampai jumpa!\n";
        break;   // keluar dari loop
    } else {
        echo "Menu tidak dikenali.\n";
    }
}
