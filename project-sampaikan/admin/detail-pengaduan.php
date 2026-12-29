<?php
require_once __DIR__ . '/../includes/admin.php';
$id = (int) ($_GET['id'] ?? 0);
$p = q('SELECT p.*, k.nama_kategori, u.nama_lengkap, u.nim, u.email, u.no_hp, u.program_studi
    FROM pengaduan p JOIN users u ON u.id = p.user_id JOIN kategori k ON k.id = p.kategori_id WHERE p.id = ?', [$id])[0] ?? null;
if (!$p) kembali('pengaduan.php', 'Data tidak ditemukan.', 'error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $status = input('status');
    $isi = trim(input('isi'));
    if (!in_array($status, ['Pending', 'Diproses', 'Selesai'], true)) kembali("detail-pengaduan.php?id=$id", 'Status tidak valid.', 'error');
    $koneksi->begin_transaction();
    if ($status !== $p['status']) {
        q('UPDATE pengaduan SET status = ? WHERE id = ?', [$status, $id]);
        q('INSERT INTO riwayat_status (pengaduan_id, status) VALUES (?, ?)', [$id, $status]);
    }
    if ($isi !== '') q('INSERT INTO tanggapan (pengaduan_id, admin_id, isi_tanggapan) VALUES (?, ?, ?)', [$id, $user['id'], $isi]);
    $koneksi->commit();
    kembali("detail-pengaduan.php?id=$id", 'Perubahan disimpan.');
}

buka('Detail Pengaduan'); ?>
<div class="dua">
    <section class="card">
        <h2><?= e($p['judul']) ?></h2><?= badge($p['status']) ?>
        <dl>
            <?php foreach (['Nomor tiket' => 'nomor_tiket', 'Pelapor' => 'nama_lengkap', 'NIM' => 'nim', 'Email' => 'email',
                'Nomor HP' => 'no_hp', 'Program studi' => 'program_studi', 'Kategori' => 'nama_kategori',
                'Diajukan' => 'created_at', 'Tanggal kejadian' => 'tanggal_kejadian', 'Lokasi' => 'lokasi_kejadian',
                'Kronologi' => 'kronologi', 'Harapan atau solusi' => 'harapan_solusi'] as $label => $kolom): ?>
                <dt><?= $label ?></dt><dd><?= e($p[$kolom] ?: '-') ?></dd>
            <?php endforeach; ?>
            <dt>Bukti</dt><dd><?php if ($p['bukti_file']): ?><a href="../berkas.php?id=<?= $id ?>" target="_blank">Lihat file</a><?php else: ?>Tidak ada<?php endif; ?></dd>
        </dl>
    </section>
    <section class="card">
        <h2>Tindak lanjut</h2>
        <form method="post">
            <?= csrf_field() ?>
            <label>Status<select name="status">
                <?php foreach (['Pending', 'Diproses', 'Selesai'] as $s): ?>
                    <option <?= $p['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select></label>
            <label>Tanggapan<textarea name="isi" rows="5" placeholder="Tulis tanggapan atau hasil penyelesaian"></textarea></label>
            <button type="submit">Simpan</button>
        </form>
        <h2>Riwayat tanggapan</h2>
        <?php foreach (q('SELECT isi_tanggapan, created_at FROM tanggapan WHERE pengaduan_id = ? ORDER BY id', [$id]) as $t): ?>
            <p><?= nl2br(e($t['isi_tanggapan'])) ?><br><small class="kosong"><?= e($t['created_at']) ?></small></p>
        <?php endforeach; ?>
    </section>
</div>
<?php tutup();
