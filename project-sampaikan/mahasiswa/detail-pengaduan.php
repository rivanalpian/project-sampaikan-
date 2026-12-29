<?php
require_once __DIR__ . '/../includes/auth-check.php';
$user = wajib_login('mahasiswa');
$id = (int) ($_GET['id'] ?? 0);

// Validasi kepemilikan: harus cocok dengan user_id
$stmt = $koneksi->prepare('SELECT p.*, k.nama_kategori FROM pengaduan p
    JOIN kategori k ON k.id = p.kategori_id WHERE p.id = ? AND p.user_id = ?');
$stmt->execute([$id, $user['id']]);
$p = $stmt->get_result()->fetch_assoc();
if (!$p) {
    http_response_code(404);
    exit('Pengaduan tidak ditemukan. <a href="riwayat.php">Kembali</a>');
}

$stmt = $koneksi->prepare('SELECT status, created_at FROM riwayat_status WHERE pengaduan_id = ? ORDER BY id');
$stmt->execute([$id]);
$riwayat = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt = $koneksi->prepare('SELECT isi_tanggapan, created_at FROM tanggapan WHERE pengaduan_id = ? ORDER BY id');
$stmt->execute([$id]);
$tanggapan = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$judul_halaman = 'Detail Pengaduan';
$pakai_sidebar = true;
require __DIR__ . '/../includes/header.php';
?>
<main class="content">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <?php if (isset($_GET['baru'])): ?><p class="alert alert-ok">Pengaduan berhasil dikirim.</p><?php endif; ?>
    <div class="dua">
        <section class="card">
            <h2><?= e($p['judul']) ?></h2>
            <span class="badge badge-<?= strtolower($p['status']) ?>"><?= e($p['status']) ?></span>
            <dl>
                <?php foreach (['Nomor tiket' => $p['nomor_tiket'], 'Kategori' => $p['nama_kategori'],
                    'Diajukan' => date('d/m/Y H:i', strtotime($p['created_at'])),
                    'Tanggal kejadian' => date('d/m/Y', strtotime($p['tanggal_kejadian'])),
                    'Lokasi' => $p['lokasi_kejadian'], 'Kronologi' => $p['kronologi'],
                    'Harapan atau solusi' => $p['harapan_solusi']] as $label => $isi): ?>
                    <dt><?= $label ?></dt><dd><?= e($isi) ?></dd>
                <?php endforeach; ?>
                <dt>Bukti</dt>
                <dd><?php if ($p['bukti_file']): ?><a href="../berkas.php?id=<?= $id ?>" target="_blank">Lihat file</a><?php else: ?>Tidak ada<?php endif; ?></dd>
            </dl>
        </section>
        <section class="card">
            <h2>Perkembangan</h2>
            <ul class="aktivitas">
                <?php foreach ($riwayat as $r): ?>
                    <li><?= e($r['status']) ?><small class="kosong"><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></small></li>
                <?php endforeach; ?>
            </ul>
            <h2>Tanggapan admin</h2>
            <?php if (!$tanggapan): ?><p class="kosong">Belum ada tanggapan.</p><?php endif; ?>
            <?php foreach ($tanggapan as $t): ?>
                <p><?= nl2br(e($t['isi_tanggapan'])) ?><br><small class="kosong"><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></small></p>
            <?php endforeach; ?>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
