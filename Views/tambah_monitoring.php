<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tambah Data Monitoring Sampah Kota">
    <title>Tambah Monitoring - SmartWaste Monitor</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php require __DIR__ . '/navbar.php'; ?>

<main id="konten-utama">
<div class="wrapper">
    <div class="page-title">Tambah Data Monitoring Sampah</div>
    <p class="info-text">Isi formulir di bawah ini sesuai kondisi di lapangan.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?> <a href="monitoring.php">Lihat daftar monitoring</a>.</div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="tambah_monitoring.php" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label for="lokasi">Lokasi Tempat Sampah</label>
                    <input type="text" id="lokasi" name="lokasi_tempat_sampah" placeholder="cth: Pasar Kota, Taman Kota, Terminal, Sekolah..." value="<?= htmlspecialchars($_POST['lokasi_tempat_sampah'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="waktu">Waktu Monitoring</label>
                    <input type="datetime-local" id="waktu" name="waktu_monitoring" value="<?= $_POST['waktu_monitoring'] ?? '' ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="volume">Volume Sampah (%)</label>
                    <input type="number" id="volume" name="volume_sampah" min="0" max="100" placeholder="Contoh: 65" value="<?= $_POST['volume_sampah'] ?? '' ?>" required>
                    <small style="color:#888; font-size:11px;">0–40%: Kosong | 41–80%: Penuh | &gt;80%: Overflow</small>
                </div>
                <div class="form-group">
                    <label for="foto">Foto Bukti <small style="color:#888">(jpg/jpeg/png)</small></label>
                    <input type="file" id="foto" name="foto_bukti" accept=".jpg,.jpeg,.png" required>
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Kondisi Lapangan</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Jelaskan kondisi tempat sampah yang ditemukan..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Simpan Monitoring</button>
                <a href="monitoring.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</main>

<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
