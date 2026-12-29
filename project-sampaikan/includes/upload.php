<?php
// Simpan file upload dengan aman. Hasil: nama file acak, atau null jika tidak ada file.
function simpan_upload($field, $folder, $izin, &$error) {
    $f = $_FILES[$field] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) {
        $error[] = 'Upload gagal. Ukuran file maksimal 2 MB.';
        return null;
    }
    // Cek ekstensi DAN isi file (MIME type)
    $ext  = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($izin[$ext]) || $izin[$ext] !== $mime) {
        $error[] = 'Jenis file tidak diizinkan. Gunakan: ' . implode(', ', array_keys($izin)) . '.';
        return null;
    }
    $nama = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . "/../assets/uploads/$folder/$nama")) {
        $error[] = 'File tidak bisa disimpan.';
        return null;
    }
    return $nama;
}
const TIPE_GAMBAR = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
