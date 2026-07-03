<?php
$daftarBarang = [];   // array penampung semua barang
$idBerikutnya = 1;    // untuk ID otomatis


while (true) {
    echo "\n=== SISTEM PEMINJAMAN BARANG UPATIK ===\n";
    echo "1. Tambah  2. Lihat  3. Hapus  4. Keluar\n";
    $pilih = readline("Pilih menu: ");


    if ($pilih == "1") {
        // --- TAMBAH ---
        $nama = readline("Nama Barang   : ");
        $peminjam = readline("Nama Peminjam : ");


        $barangBaru = [
            "id"       => $idBerikutnya,
            "nama"     => $nama,
            "peminjam" => $peminjam,
            "status"   => "Dipinjam"
        ];
        $daftarBarang[] = $barangBaru;   // PUSH
        $idBerikutnya++;
        echo "Barang berhasil ditambahkan!\n";
    } elseif ($pilih == "2") {
        // --- LIHAT ---
        if (count($daftarBarang) == 0) {
            echo "Belum ada barang dipinjam.\n";
        } else {
            $no = 1;
            foreach ($daftarBarang as $b) {
                // Tampilan disesuaikan: Menampilkan ID agar pengguna tahu 
                // angka berapa yang harus diketik saat ingin menghapus
                echo $no . ". [ID: " . $b["id"] . "] " . $b["nama"]
                    . " | " . $b["peminjam"]
                    . " | " . $b["status"] . "\n";
                $no++;
            }
        }
    } elseif ($pilih == "3") {
        // --- HAPUS ---
        //Jika tidak ada barang, tampilkan pesan error dan lanjutkan ke menu utama
        if (count($daftarBarang) == 0) {
            echo "Belum ada barang dipinjam.\n";
            continue;
        }
        $idHapus = (int) readline("Masukkan ID barang yang ingin dihapus: ");
        // membuat $index untuk menyimpan index array dari barang yang ingin dihapus
        $index = -1;
        foreach ($daftarBarang as $i => $barang) {
            if ($barang["id"] == $idHapus) {
                $index = $i;
                break;
            }
        }
        if ($index != -1) {
            //       Hapus menggunakan fungsi array_splice().    
            array_splice($daftarBarang, $index, 1);
            echo "Barang berhasil dihapus!\n";
            //       Jika barang tidak ditemukan, cetak pesan error.
        } else {
            echo "Barang tidak dikenali.\n";
        }
    } elseif ($pilih == "4") {
        echo "Terima kasih!\n";
        break;
    } else {
        echo "Menu tidak dikenali.\n";
    }
}
