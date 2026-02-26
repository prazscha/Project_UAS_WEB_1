<?php
// Ambil nomor nota dari URL
$nota_tujuan = $_GET['nota'] ?? '';

// Cari data transaksi berdasarkan nota di session
$data_trx = null;
if (isset($_SESSION['transaksi'])) {
    foreach ($_SESSION['transaksi'] as $trx) {
        if ($trx['no_nota'] == $nota_tujuan) {
            $data_trx = $trx;
            break;
        }
    }
}

// Jika data tidak ditemukan
if (!$data_trx) {
    echo "<div class='card'><h3>Transaksi tidak ditemukan!</h3><a href='dashboard.php?page=transaksi&group=Transaksi' class='btn btn-edit'>Kembali</a></div>";
    return;
}
?>

<style>
    .card {
        background: white;
        padding: 20px;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .info-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        border-bottom: 2px solid #f4f4f4;
        padding-bottom: 10px;
    }
    .info-header table {
        width: auto;
        text-align: left;
    }
    .info-header td {
        border: none;
        padding: 5px 10px;
        text-align: left;
    }
    .total-bayar {
        font-size: 20px;
        font-weight: bold;
        color: #2c3e50;
        text-align: right;
        margin-top: 20px;
    }
    .btn-print {
        background: #34495e;
        margin-top: 20px;
        display: inline-block;
    }
</style>

<div class="card">
    <div class="card-header">
        <h3>Detail Transaksi: <?= $data_trx['no_nota']; ?></h3>
        <a href="dashboard.php?page=transaksi&group=Transaksi" class="btn btn-edit">Kembali</a>
    </div>

    <div class="info-header">
        <table>
            <tr>
                <td><strong>Customer</strong></td>
                <td>: <?= $data_trx['customer']; ?></td>
            </tr>
            <tr>
                <td><strong>Tanggal</strong></td>
                <td>: <?= date('d F Y', strtotime($data_trx['tanggal'])); ?></td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $data_trx['nama_barang'] ?? 'Produk Tidak Diketahui'; ?></td>
                <td>Rp <?= number_format($data_trx['harga_satuan'] ?? 0, 0, ',', '.'); ?></td>
                <td><?= $data_trx['jumlah'] ?? 0; ?></td>
                <td>Rp <?= number_format($data_trx['total'] ?? 0, 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="total-bayar">
        TOTAL BAYAR: Rp <?= number_format($data_trx['total'] ?? 0, 0, ',', '.'); ?>
    </div>

    <a href="#" onclick="window.print()" class="btn btn-print">Cetak Nota</a>
</div>