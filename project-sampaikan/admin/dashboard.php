<?php
require_once __DIR__ . '/../includes/auth-check.php';
$user = wajib_login('admin');

// Admin melihat data seluruh mahasiswa
function ambil($sql) {
    global $koneksi;
    return $koneksi->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// 1. Jumlah per status
$jumlah = ['Pending' => 0, 'Diproses' => 0, 'Selesai' => 0];
foreach (ambil('SELECT status, COUNT(*) AS total FROM pengaduan GROUP BY status') as $b) {
    $jumlah[$b['status']] = (int) $b['total'];
}
$total = array_sum($jumlah);

// 2. Pengaduan per bulan, 6 bulan terakhir
$nama_bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$per_bulan = [];
for ($i = 5; $i >= 0; $i--) {
    $per_bulan[date('Y-m', strtotime(date('Y-m-01') . " -$i months"))] = 0;
}
$sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan, COUNT(*) AS total
        FROM pengaduan GROUP BY bulan";
foreach (ambil($sql) as $b) {
    if (isset($per_bulan[$b['bulan']])) $per_bulan[$b['bulan']] = (int) $b['total'];
}
$tertinggi = max(1, max($per_bulan));

// Batas potongan grafik donat (persen)
$p1 = $total ? $jumlah['Pending'] / $total * 100 : 0;
$p2 = $total ? $p1 + $jumlah['Diproses'] / $total * 100 : 0;
$donat = $total
    ? "conic-gradient(#f5a623 0 $p1%, #3b6ef5 $p1% $p2%, #2fae66 $p2% 100%)"
    : '#e8e9f1';

// 3. Lima pengaduan terbaru beserta nama pelapor
$terbaru = ambil('SELECT p.id, p.nomor_tiket, p.judul, p.status, p.created_at, u.nama_lengkap
    FROM pengaduan p JOIN users u ON u.id = p.user_id
    ORDER BY p.created_at DESC, p.id DESC LIMIT 5');

// 4. Aktivitas penanganan
$aktivitas = ambil("SELECT p.nomor_tiket, CONCAT('Status: ', r.status) AS ket, r.created_at AS waktu
    FROM riwayat_status r JOIN pengaduan p ON p.id = r.pengaduan_id
    UNION ALL
    SELECT p.nomor_tiket, 'Tanggapan diberikan', t.created_at
    FROM tanggapan t JOIN pengaduan p ON p.id = t.pengaduan_id
    ORDER BY waktu DESC LIMIT 6");

// 5. Jumlah per kategori (termasuk yang masih 0)
$per_kategori = ambil('SELECT k.nama_kategori, COUNT(p.id) AS total FROM kategori k
    LEFT JOIN pengaduan p ON p.kategori_id = k.id
    GROUP BY k.id, k.nama_kategori ORDER BY total DESC, k.id');

$judul_halaman = 'Dashboard';
$pakai_sidebar = true;
require __DIR__ . '/../includes/header.php';
?>
<main class="content">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>

    <div class="grid">
        <div class="card"><small>Total pengaduan</small><strong><?= $total ?></strong></div>
        <?php foreach ($jumlah as $status => $n): ?>
            <div class="card">
                <span class="badge badge-<?= strtolower($status) ?>"><?= $status ?></span>
                <strong><?= $n ?></strong>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="dua">
        <section class="card">
            <h2>Pengaduan 6 bulan terakhir</h2>
            <div class="batang">
                <?php foreach ($per_bulan as $bulan => $n): ?>
                    <div>
                        <small><?= $n ?></small>
                        <i style="height:<?= round($n / $tertinggi * 75) ?>%"></i>
                        <small><?= $nama_bulan[(int) substr($bulan, 5)] ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="card">
            <h2>Komposisi status</h2>
            <div class="donat" style="background:<?= $donat ?>"><span><?= $total ?></span></div>
            <ul class="legenda">
                <?php foreach ($jumlah as $status => $n): ?>
                    <li><span class="badge badge-<?= strtolower($status) ?>"><?= $status ?></span> <?= $n ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>

    <section class="card" style="margin-bottom:20px">
        <h2>Pengaduan per kategori</h2>
        <?php foreach ($per_kategori as $k): ?>
            <div class="kat">
                <div><span><?= e($k['nama_kategori']) ?></span><b><?= (int) $k['total'] ?></b></div>
                <progress max="<?= max(1, $total) ?>" value="<?= (int) $k['total'] ?>"></progress>
            </div>
        <?php endforeach; ?>
    </section>

    <div class="dua">
        <section class="card">
            <h2>Pengaduan terbaru</h2>
            <?php if (!$terbaru): ?>
                <p class="kosong">Belum ada pengaduan masuk.</p>
            <?php else: ?>
                <div class="table-wrap"><table>
                    <tr><th>Tiket</th><th>Judul</th><th>Pelapor</th><th>Tanggal</th><th>Status</th></tr>
                    <?php foreach ($terbaru as $p): ?>
                        <tr>
                            <td><a href="detail-pengaduan.php?id=<?= (int) $p['id'] ?>"><?= e($p['nomor_tiket']) ?></a></td>
                            <td><?= e($p['judul']) ?></td>
                            <td><?= e($p['nama_lengkap']) ?></td>
                            <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                            <td><span class="badge badge-<?= strtolower($p['status']) ?>"><?= e($p['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </table></div>
            <?php endif; ?>
        </section>
        <section class="card">
            <h2>Aktivitas penanganan</h2>
            <?php if (!$aktivitas): ?><p class="kosong">Belum ada aktivitas.</p><?php endif; ?>
            <ul class="aktivitas">
                <?php foreach ($aktivitas as $a): ?>
                    <li><?= e($a['ket']) ?><small class="kosong"><?= e($a['nomor_tiket']) ?>, <?= date('d/m/Y H:i', strtotime($a['waktu'])) ?></small></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
