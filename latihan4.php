<?php
$daftar = [
    ["nama" => "Proyektor", "status" => "Dipinjam"],
    ["nama" => "Laptop",    "status" => "Tersedia"],
    ["nama" => "Komputer",  "status" => "Tidak Tersedia"],
];
 
$no = 1;
foreach ($daftar as $b) {
    echo $no . ". " . $b["nama"] . " - " . $b["status"] . "\n";
    $no++;
}
