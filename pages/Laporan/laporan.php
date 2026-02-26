<style>
    .card {
        background: white;
        padding: 20px;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .card-header {
        border-bottom: 2px solid #f4f4f4;
        margin-bottom: 20px;
        padding-bottom: 10px;
    }
    .summary-box {
        background: #2980b9;
        color: white;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        display: inline-block;
        min-width: 250px;
    }
    .summary-box h4 { margin: 0; font-size: 14px; opacity: 0.8; }
    .summary-box h2 { margin: 5px 0 0 0; }
    
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
    th { background: #f8f8f8; }
    
    .btn-print {
        background: #7f8c8d;
        color: white;
        padding: 8px 15px;
        text-decoration: none;
        border-radius: 4px;
        float: right;
    }
</style>

<div class="card">
    <div class="card-header">
        <a href="#" onclick="window.print()" class="btn-print">Cetak Laporan</a>
        <h3>Laporan Penjualan</h3>
    </div>

    <?php
    $total_pendapatan = 0;
    $jumlah_transaksi = 0;

    if (isset($_SESSION['transaksi'])) {
        foreach ($_SESSION['transaksi'] as $trx) {
            $total_pendapatan += (int)$trx['total'];
            $jumlah_transaksi++;
        }
    }
    ?>

    <div class="summary-box">
        <h4>Total Pendapatan</h4>
        <h2>Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></h2>
    </div>
    <div class="summary-box" style="background: #27ae60; margin-left: 10px;">
        <h4>Jumlah Transaksi</h4>
        <h2><?= $jumlah_transaksi; ?> Pesanan</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>No. Nota</th>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Total Item</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($jumlah_transaksi > 0) {
                $i = 1;
                foreach ($_SESSION['transaksi'] as $trx) {
                    echo "<tr>";
                    echo "<td>" . $i++ . "</td>";
                    echo "<td>" . date('d/m/Y', strtotime($trx['tanggal'])) . "</td>";
                    echo "<td>" . $trx['no_nota'] . "</td>";
                    echo "<td>" . $trx['customer'] . "</td>";
                    echo "<td>" . $trx['nama_barang'] . "</td>";
                    echo "<td>" . $trx['jumlah'] . "</td>";
                    echo "<td>Rp " . number_format($trx['total'], 0, ',', '.') . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>Tidak ada data transaksi untuk dilaporkan.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>