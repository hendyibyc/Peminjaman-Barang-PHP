<?php
$daftarBarang = [ 
    ["id" => 1, "nama" => "Proyektor", "status" => "Dipinjam"],
    ["id" => 2, "nama" => "Laptop", "status" => "Tersedia"],
    ["id" => 3, "nama" => "Kabel HDMI", "status" => "Dipinjam"]
];

echo $daftarBarang[0]["nama"];    // Proyektor
echo $daftarBarang[1]["status"];  // Tersedia
