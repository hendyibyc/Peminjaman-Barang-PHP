<?php
while (true) {
    echo "\n1. Sapa  2. Info  3. Keluar\n";
    $pilih = readline("Menu: ");
 
    if ($pilih == "1") {
        echo "Halo!\n";
    } elseif ($pilih == "2") {
        echo "Ini aplikasi latihan.\n";
    } elseif ($pilih == "3") {
        break;
    } else {
        echo "Menu salah.\n";
    }
}
