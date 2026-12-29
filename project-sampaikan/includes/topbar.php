<div class="topbar">
    <button class="toggle" type="button" aria-label="Buka menu">&#9776;</button>
    <h1><?= e($judul_halaman) ?></h1>
    <div class="profil">
        <span class="avatar"><?= e(mb_strtoupper(mb_substr($user['nama_lengkap'], 0, 1))) ?></span>
        <span><?= e($user['nama_lengkap']) ?></span>
    </div>
</div>
