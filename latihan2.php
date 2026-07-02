<?php
$barang = ["Proyektor", "Laptop"];
 
$barang[] = "Mouse";                       // push
echo "Jumlah: " . count($barang) . "\n";
 
array_pop($barang);                       // hapus terakhir
echo "Jumlah: " . count($barang) . "\n";

