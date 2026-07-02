<?php
$daftar = [
    ["nama" => "Proyektor", "status" => "Dipinjam"],
    ["nama" => "Laptop",    "status" => "Tersedia"],
    ["nama" => "HDMI",      "status" => "Dipinjam"],
];
 
$dipinjam = array_filter($daftar, function ($b) {
    return $b["status"] === "Dipinjam";
});
// $dipinjam berisi Proyektor & HDMI saja