<?php
include 'config.php';

// Ambil data statistik untuk ringkasan laporan
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM voters"));
$masuk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM voters WHERE status = 'sudah' OR is_voted = 1"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan_SRA_VOTING_<?= date('Ymd'); ?></title>
    <style>
        body { font-family: 'Arial', sans-serif; color: #333; line-height: 1.6; }
        .container { width: 90%; margin: auto; padding: 20px; }
        .header { text-align: center; border-bottom: 3px double #333; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; text-transform: uppercase; font-size: 24px; }
        .header p { margin: 5px 0 0; font-size: 14px; color: #666; }
        
        .stats-grid { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .stat-box { border: 1px solid #ddd; padding: 15px; width: 45%; border-radius: 8px; }
        .stat-box small { text-transform: uppercase; font-size: 10px; font-weight: bold; color: #888; }
        .stat-box div { font-size: 20px; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 12px; }
        th { background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; text-align: left; text-transform: uppercase; }
        td { border: 1px solid #e2e8f0; padding: 10px; }
        tr:nth-child(even) { background-color: #fcfcfc; }
        
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-pending { background: #f1f5f9; color: #64748b; }
        
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .container { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Laporan Hasil Token SRA-VOTING</h1>
            <p>SMA Trenmatika | Sistem Pemilihan Digital Berbasis Website</p>
        </div>

        <div class="stats-grid">
            <div class="stat-box">
                <small>Total Database Pemilih</small>
                <div><?= $total; ?> Peserta</div>
            </div>
            <div class="stat-box">
                <small>Total Suara Terverifikasi</small>
                <div><?= $masuk; ?> Suara</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="30%">Kode Token</th>
                    <th width="20%">Kategori (Gender)</th>
                    <th width="25%">Status Partisipasi</th>
                    <th width="20%">Waktu Generate</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($conn, "SELECT * FROM voters ORDER BY gender ASC, id DESC");
                while($row = mysqli_fetch_array($query)):
                    $is_done = ($row['status'] == 'sudah' || $row['is_voted'] == 1);
                ?>
                <tr>
                    <td align="center"><?= $no++; ?></td>
                    <td style="font-family: monospace; font-size: 14px; font-weight: bold; letter-spacing: 1px;">
                        <?= $row['token']; ?>
                    </td>
                    <td><?= strtoupper($row['gender']); ?></td>
                    <td>
                        <span class="badge <?= $is_done ? 'badge-success' : 'badge-pending'; ?>">
                            <?= $is_done ? 'SUDAH MEMILIH' : 'BELUM MEMILIH'; ?>
                        </span>
                    </td>
                    <td style="color: #888;"><?= date('d/m/Y H:i'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <p style="margin-top: 50px; text-align: right; font-size: 12px; font-style: italic;">
            Dicetak secara otomatis oleh Sistem SRA-VOTING pada <?= date('d F Y, H:i'); ?>
        </p>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>