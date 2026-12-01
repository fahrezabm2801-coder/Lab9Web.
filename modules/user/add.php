<?php
require_once __DIR__ . '/../../config/database.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!cekCsrf()) {
        $error = 'Token keamanan tidak valid. Muat ulang halaman.';
    } else {
        $nama = trim($_POST['nama'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $hargaJual = (float)($_POST['harga_jual'] ?? 0);
        $hargaBeli = (float)($_POST['harga_beli'] ?? 0);
        $stok = (int)($_POST['stok'] ?? 0);
        $gambar = null;

        if ($nama === '' || $kategori === '' || $hargaJual < 0 || $hargaBeli < 0 || $stok < 0) {
            $error = 'Periksa kembali data barang.';
        } else {
            if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['file_gambar'];
                $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                if ($file['error'] !== UPLOAD_ERR_OK || !isset($allowed[$ext]) || !in_array(mime_content_type($file['tmp_name']), $allowed, true)) {
                    $error = 'File gambar harus JPG, JPEG, PNG, atau WEBP yang valid.';
                } else {
                    $filename = bin2hex(random_bytes(8)) . '.' . $ext;
                    $destination = __DIR__ . '/../../gambar/' . $filename;
                    if (move_uploaded_file($file['tmp_name'], $destination)) {
                        $gambar = 'gambar/' . $filename;
                    } else {
                        $error = 'Gagal mengunggah gambar.';
                    }
                }
            }

            if ($error === '') {
                $stmt = mysqli_prepare($conn, 'INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)');
                mysqli_stmt_bind_param($stmt, 'ssddis', $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar);
                if (mysqli_stmt_execute($stmt)) {
                    setFlash('Data barang berhasil ditambahkan.');
                    header('Location: index.php?page=user/list');
                    exit;
                }
                $error = 'Gagal menyimpan data: ' . mysqli_error($conn);
            }
        }
    }
}
?>
<section class="panel narrow">
<h2>Tambah Barang</h2>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<label>Nama Barang</label><input type="text" name="nama" required>
<label>Kategori</label>
<select name="kategori" required>
<option value="Komputer">Komputer</option><option value="Elektronik">Elektronik</option><option value="Hand Phone">Hand Phone</option>
</select>
<label>Harga Jual</label><input type="number" name="harga_jual" min="0" step="0.01" required>
<label>Harga Beli</label><input type="number" name="harga_beli" min="0" step="0.01" required>
<label>Stok</label><input type="number" name="stok" min="0" required>
<label>File Gambar (opsional)</label><input type="file" name="file_gambar" accept=".jpg,.jpeg,.png,.webp">
<button type="submit">Simpan</button> <a class="button secondary" href="index.php?page=user/list">Batal</a>
</form>
</section>
