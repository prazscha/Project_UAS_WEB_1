<?php
// LOGIKA SIMPAN (Dijalankan saat tombol Simpan ditekan)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_transaksi'])) {
    $nota    = $_POST['no_nota'];
    $tgl     = $_POST['tanggal'];
    $kode_p  = $_POST['kode_pelanggan'];
    $kode_b  = $_POST['kode_barang'];
    $qty     = (int)$_POST['jumlah'];

    // 1. Ambil data produk & kurangi stok
    foreach ($_SESSION['products'] as $key => $product) {
        if ($product['kode_barang'] == $kode_b) {
            $nama_b = $product['nama_barang'];
            $harga  = $product['harga'];
            
            // Kurangi stok di session produk
            $_SESSION['products'][$key]['stok'] -= $qty;
            break;
        }
    }

    // 2. Ambil nama pelanggan
    foreach ($_SESSION['customers'] as $cust) {
        if ($cust['kode_pelanggan'] == $kode_p) {
            $nama_p = $cust['nama_pelanggan'];
            break;
        }
    }

    // 3. Simpan ke session transaksi
    $_SESSION['transaksi'][] = [
        'no_nota' => $nota,
        'tanggal' => $tgl,
        'customer' => $nama_p,
        'nama_barang' => $nama_b,
        'harga_satuan' => $harga,
        'jumlah' => $qty,
        'total' => $harga * $qty
    ];

    // Redirect balik ke list transaksi
    echo "<script>window.location.href='dashboard.php?page=transaksi&group=Transaksi';</script>";
}
?>

<style>
    .card { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
    .btn-simpan { background: #27ae60; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 4px; }
</style>

<div class="card">
    <h3>Tambah Transaksi Baru</h3>
    <form method="POST">
        <div class="form-group">
            <label>No. Nota</label>
            <input type="text" name="no_nota" value="TRX-<?= time(); ?>" readonly>
        </div>
        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
        </div>
        <div class="form-group">
            <label>Pelanggan</label>
            <select name="kode_pelanggan" required>
                <?php foreach ($_SESSION['customers'] as $c) : ?>
                    <option value="<?= $c['kode_pelanggan']; ?>"><?= $c['nama_pelanggan']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Produk</label>
            <select name="kode_barang" required>
                <?php foreach ($_SESSION['products'] as $p) : ?>
                    <option value="<?= $p['kode_barang']; ?>"><?= $p['nama_barang']; ?> (Stok: <?= $p['stok']; ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah" min="1" value="1" required>
        </div>
        <button type="submit" name="simpan_transaksi" class="btn-simpan">Simpan Transaksi</button>
    </form>
</div>