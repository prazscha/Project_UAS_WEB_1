<?php
// Ambil nomor nota yang akan dihapus dari URL
$nota_hapus = $_GET['nota'] ?? '';

if ($nota_hapus != '' && isset($_SESSION['transaksi'])) {
    
    // 1. Cari data transaksi yang mau dihapus untuk tahu produk & jumlahnya
    foreach ($_SESSION['transaksi'] as $key => $trx) {
        if ($trx['no_nota'] == $nota_hapus) {
            $kode_barang_terbeli = $trx['nama_barang']; // Kita pakai nama/kode untuk identifikasi
            $jumlah_terbeli = (int)$trx['jumlah'];

            // 2. KEMBALIKAN STOK KE PRODUK
            // Kita cari produknya di session products
            if (isset($_SESSION['products'])) {
                foreach ($_SESSION['products'] as $index_p => $product) {
                    // Jika nama barang cocok, tambahkan stoknya kembali
                    if ($product['nama_barang'] == $kode_barang_terbeli) {
                        $_SESSION['products'][$index_p]['stok'] += $jumlah_terbeli;
                        break;
                    }
                }
            }

            // 3. HAPUS DARI SESSION TRANSAKSI
            unset($_SESSION['transaksi'][$key]);
            
            // Re-index array supaya tidak ada kunci yang lompat
            $_SESSION['transaksi'] = array_values($_SESSION['transaksi']);
            break;
        }
    }
}

// Setelah selesai, arahkan kembali ke halaman list transaksi
echo "<script>
    alert('Transaksi berhasil dihapus dan stok telah dikembalikan.');
    window.location.href='dashboard.php?page=transaksi&group=Transaksi';
</script>";
exit;
?>