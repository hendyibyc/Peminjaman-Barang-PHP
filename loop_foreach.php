<?php
$daftarBarang = [
    ["nama" => "Proyektor", "status" => "Dipinjam"],
    ["nama" => "Laptop",    "status" => "Tersedia"],
];
$nomor = 1;
foreach ($daftarBarang as $barang) {
    echo $nomor . ". " . $barang["nama"]
       . " [" . $barang["status"] . "]\n";
    $nomor++;
}
// Output:
// 1. Proyektor [Dipinjam]
// 2. Laptop [Tersedia]
