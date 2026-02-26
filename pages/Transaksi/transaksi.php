<style>
    .card {
        background: white;
        padding: 20px;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .btn {
        padding: 8px 12px;
        text-decoration: none;
        border-radius: 4px;
        color: white;
        font-size: 14px;
    }

    .btn-tambah { background: #27ae60; }
    .btn-detail { background: #f39c12; }
    .btn-hapus { background: #c0392b; }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: center;
    }

    th {
        background: #f8f8f8;
    }
</style>

<div class="card">
    <div class="card-header">
        <h3>Riwayat Transaksi</h3>
        <a href="dashboard.php?page=tambah-transaksi&group=Transaksi" class="btn btn-tambah">+ Transaksi Baru</a>
    </div>
    <table>
        <tr>
            <th>No</th>
            <th>No. Nota</th>
            <th>Tanggal</th>
            <th>Customer</th>
            <th>Total Bayar</th>
            <th>Aksi</th>
        </tr>
        <?php
        if (isset($_SESSION['transaksi']) && !empty($_SESSION['transaksi'])) {
            $i = 1;
            foreach ($_SESSION['transaksi'] as $trx) {
                echo "<tr>";
                echo "<td>" . $i++ . "</td>";
                echo "<td>" . ($trx['no_nota'] ?? '-') . "</td>";
                echo "<td>" . ($trx['tanggal'] ?? '-') . "</td>";
                echo "<td>" . ($trx['customer'] ?? '-') . "</td>";
                echo "<td>Rp " . number_format((int)($trx['total'] ?? 0), 0, ',', '.') . "</td>";
                echo "<td>
                        <a href='dashboard.php?page=detail-transaksi&group=Transaksi&nota=" . ($trx['no_nota'] ?? '') . "' class='btn btn-detail'>Detail</a>
                        
                        <a href='dashboard.php?page=hapus-transaksi&group=Transaksi&nota=" . ($trx['no_nota'] ?? '') . "' 
                        class='btn btn-hapus' 
                        onclick=\"return confirm('Yakin ingin menghapus transaksi ini? Stok akan dikembalikan.')\">
                        Hapus
                        </a>
                    </td>";
            }
        } else {
            echo "<tr><td colspan='6'>Belum ada transaksi hari ini.</td></tr>";
        }
        ?>
    </table>
</div>