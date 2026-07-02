<?php
$barang = ["Proyektor", "Laptop"];
 
$barang[] = "Kabel HDMI";       // PUSH: tambah di akhir
// -> ["Proyektor", "Laptop", "Kabel HDMI"]
 
array_pop($barang);             // POP: hapus elemen terakhir
// -> ["Proyektor", "Laptop"]
 
array_splice($barang, 0, 1);    // SPLICE: hapus 1 elemen dari index 0
// -> ["Laptop"]
print_r($barang);