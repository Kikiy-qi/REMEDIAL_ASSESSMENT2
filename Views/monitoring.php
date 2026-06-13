<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar Data Monitoring Sampah Kota">
    <title>Daftar Monitoring - SmartWaste Monitor</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php require __DIR__ . '/navbar.php'; ?>

<main id="konten-utama">
<div class="wrapper">
    <div class="top-bar">
        <div class="page-title" style="margin-bottom:0">Daftar Monitoring Sampah</div>
        <a href="tambah_monitoring.php" class="btn btn-primary">+ Tambah Monitoring</a>
    </div>
    <p class="info-text">Menampilkan semua data monitoring sampah yang Anda buat.</p>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Lokasi Tempat Sampah</th>
                        <th>Waktu Monitoring</th>
                        <th>Volume Sampah</th>
                        <th>Status Kondisi</th>
                        <th>Deskripsi</th>
                        <th>Bukti Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data_monitoring)): ?>
                        <tr><td colspan="8" style="text-align:center; color:#aaa; padding:20px;">Belum ada data monitoring. <a href="tambah_monitoring.php">Tambah sekarang</a>.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($data_monitoring as $row): ?>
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
                            <td style="max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                <?= htmlspecialchars($row['deskripsi']) ?>
                            </td>
                            <td>
                                <?php if ($row['foto_bukti'] && file_exists(__DIR__ . '/../uploads/' . $row['foto_bukti'])): ?>
                                    <a href="uploads/<?= $row['foto_bukti'] ?>" target="_blank">
                                        <img src="uploads/<?= $row['foto_bukti'] ?>" class="foto-kecil" alt="foto bukti">
                                    </a>
                                <?php else: ?>
                                    <span style="color:#aaa; font-size:11px;">-</span>
                                <?php endif; ?>
                            </td>
                            <td style="white-space:nowrap;">
                                <a href="edit_monitoring.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus_monitoring.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data monitoring ini?')">Hapus</a>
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
