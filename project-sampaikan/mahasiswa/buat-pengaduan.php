<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../includes/upload.php';
$user = wajib_login('mahasiswa');
$kategori = $koneksi->query('SELECT id, nama_kategori FROM kategori ORDER BY id')->fetch_all(MYSQLI_ASSOC);

$error = [];
$d = ['kategori_id' => '', 'judul' => '', 'tanggal' => '', 'lokasi' => '', 'kronologi' => '', 'harapan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($d as $k => $v) $d[$k] = trim(input($k));

    if (!in_array((int) $d['kategori_id'], array_map('intval', array_column($kategori, 'id')), true)) $error[] = 'Pilih kategori.';
    if (in_array('', $d, true)) $error[] = 'Semua kolom teks wajib diisi.';
    if (mb_strlen($d['judul']) > 150 || mb_strlen($d['lokasi']) > 150) $error[] = 'Judul dan lokasi maksimal 150 karakter.';
    $tgl = DateTime::createFromFormat('Y-m-d', $d['tanggal']);
    if (!$tgl || $tgl->format('Y-m-d') !== $d['tanggal'] || $d['tanggal'] > date('Y-m-d')) $error[] = 'Tanggal kejadian tidak valid.';

    $bukti = $error ? null : simpan_upload('bukti', 'pengaduan', TIPE_GAMBAR + ['pdf' => 'application/pdf'], $error);

    if (!$error) {
        $awalan = 'SMP-' . date('Ymd') . '-';
        // Ulangi jika nomor tiket kebetulan dipakai bersamaan
        for ($coba = 1; $coba <= 3; $coba++) {
            try {
                $koneksi->begin_transaction();
                $stmt = $koneksi->prepare('SELECT MAX(nomor_tiket) FROM pengaduan WHERE nomor_tiket LIKE ?');
                $stmt->execute([$awalan . '%']);
                $terakhir = $stmt->get_result()->fetch_row()[0];
                $tiket = $awalan . str_pad((int) substr((string) $terakhir, -4) + 1, 4, '0', STR_PAD_LEFT);

                $stmt = $koneksi->prepare('INSERT INTO pengaduan (nomor_tiket, user_id, kategori_id, judul,
                    tanggal_kejadian, lokasi_kejadian, kronologi, harapan_solusi, bukti_file) VALUES (?,?,?,?,?,?,?,?,?)');
                $stmt->execute([$tiket, $user['id'], $d['kategori_id'], $d['judul'], $d['tanggal'],
                    $d['lokasi'], $d['kronologi'], $d['harapan'], $bukti]);
                $id = $koneksi->insert_id;
                $koneksi->prepare("INSERT INTO riwayat_status (pengaduan_id, status) VALUES (?, 'Pending')")->execute([$id]);
                $koneksi->commit();
                alihkan('detail-pengaduan.php?id=' . $id . '&baru=1');
            } catch (mysqli_sql_exception $ex) {
                $koneksi->rollback();
                if ($ex->getCode() !== 1062 || $coba === 3) {
                    error_log($ex->getMessage());
                    $error[] = 'Pengaduan gagal disimpan. Coba lagi.';
                    if ($bukti) unlink(__DIR__ . '/../assets/uploads/pengaduan/' . $bukti);
                    break;
                }
            }
        }
    }
}

$judul_halaman = 'Buat Pengaduan';
$pakai_sidebar = true;
require __DIR__ . '/../includes/header.php';
?>
<main class="content">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <?php foreach ($error as $pesan): ?><p class="alert alert-error"><?= e($pesan) ?></p><?php endforeach; ?>
    <form method="post" enctype="multipart/form-data" class="card form">
        <?= csrf_field() ?>
        <label class="penuh">Nomor tiket<input value="Dibuat otomatis saat dikirim" disabled></label>
        <label>Kategori<select name="kategori_id" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= (int) $k['id'] ?>" <?= $d['kategori_id'] == $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Tanggal kejadian<input type="date" name="tanggal" max="<?= date('Y-m-d') ?>" value="<?= e($d['tanggal']) ?>" required></label>
        <label>Judul<input name="judul" maxlength="150" value="<?= e($d['judul']) ?>" required></label>
        <label>Lokasi kejadian<input name="lokasi" maxlength="150" value="<?= e($d['lokasi']) ?>" required></label>
        <label class="penuh">Kronologi<textarea name="kronologi" rows="5" required><?= e($d['kronologi']) ?></textarea></label>
        <label class="penuh">Harapan atau solusi<textarea name="harapan" rows="3" required><?= e($d['harapan']) ?></textarea></label>
        <label class="penuh">Bukti (opsional; JPG, PNG, PDF; maks 2 MB)<input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf"></label>
        <div class="penuh"><button type="submit">Kirim pengaduan</button></div>
    </form>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
