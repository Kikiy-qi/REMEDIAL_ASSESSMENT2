<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SmartWaste Monitor</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php require __DIR__ . '/navbar.php'; ?>

<main id="konten-utama">
<div class="wrapper">
    <div class="page-title">Dashboard</div>
    <p class="info-text">Selamat datang, <strong><?= htmlspecialchars($nama) ?></strong>.</p>

    <div class="stats-grid">
        <div class="stat-box">
            <div class="label">Total</div>
            <div class="angka"><?= $total ?></div>
        </div>
        <div class="stat-box kosong">
            <div class="label">Kosong</div>
            <div class="angka"><?= $kosong ?></div>
        </div>
        <div class="stat-box penuh">
            <div class="label">Penuh</div>
            <div class="angka"><?= $penuh ?></div>
        </div>
        <div class="stat-box overflow">
            <div class="label">Overflow</div>
            <div class="angka"><?= $overflow ?></div>
        </div>
    </div>

    <div class="card">
        <div class="top-bar">
            <strong>Data Terbaru</strong>
            <a href="monitoring.php" class="btn btn-primary btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Lokasi</th>
                        <th>Waktu</th>
                        <th>Volume</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($terbaru)): ?>
                        <tr><td colspan="5" style="text-align:center; color:#aaa; padding: 20px;">Belum ada data.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($terbaru as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['lokasi_tempat_sampah']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['waktu_monitoring'])) ?></td>
                            <td><?= $row['volume_sampah'] ?>%</td>
                            <td>
                                <span class="badge badge-<?= strtolower($row['status_kondisi']) ?>">
                                    <?= $row['status_kondisi'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</main>

<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
