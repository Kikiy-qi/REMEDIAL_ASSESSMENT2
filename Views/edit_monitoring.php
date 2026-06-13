<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Edit Data Monitoring Sampah Kota">
    <title>Edit Monitoring - SmartWaste Monitor</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php require __DIR__ . '/navbar.php'; ?>

<main id="konten-utama">
<div class="wrapper">
    <div class="page-title">Edit Data Monitoring</div>
    <p class="info-text">Perbarui data monitoring sesuai kondisi terkini.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="edit_monitoring.php?id=<?= $data['id'] ?>" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label for="lokasi">Lokasi Tempat Sampah</label>
                    <input type="text" id="lokasi" name="lokasi_tempat_sampah" value="<?= htmlspecialchars($data['lokasi_tempat_sampah']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="waktu">Waktu Monitoring</label>
                    <input type="datetime-local" id="waktu" name="waktu_monitoring"
                        value="<?= date('Y-m-d\TH:i', strtotime($data['waktu_monitoring'])) ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="volume">Volume Sampah (%)</label>
                    <input type="number" id="volume" name="volume_sampah" min="0" max="100" value="<?= $data['volume_sampah'] ?>" required>
                    <small style="color:#888; font-size:11px;">0–40%: Kosong | 41–80%: Penuh | &gt;80%: Overflow</small>
                </div>
                <div class="form-group">
                    <label for="foto">Foto Bukti Baru <small style="color:#888">(kosongkan jika tidak ganti)</small></label>
                    <input type="file" id="foto" name="foto_bukti" accept=".jpg,.jpeg,.png">
                    <?php if ($data['foto_bukti']): ?>
                        <div style="margin-top:8px;">
                            <small style="color:#666;">Foto saat ini:</small><br>
                            <img src="uploads/<?= $data['foto_bukti'] ?>" style="width:80px; height:60px; object-fit:cover; border:1px solid #ddd; border-radius:3px; margin-top:4px;" alt="foto saat ini">
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Kondisi Lapangan</label>
                <textarea id="deskripsi" name="deskripsi"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="monitoring.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
</main>

<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
