<?php
require_once __DIR__ . '/../../config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    echo '<section class="panel"><p>ID barang tidak valid.</p></section>';
    return;
}

$stmt = mysqli_prepare($conn, 'SELECT * FROM data_barang WHERE id_barang = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$item) {
    http_response_code(404);
    echo '<section class="panel"><p>Data barang tidak ditemukan.</p></section>';
    return;
}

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
        $gambar = $item['gambar'];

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
                    if (move_uploaded_file($file['tmp_name'], __DIR__ . '/../../gambar/' . $filename)) {
                        $gambar = 'gambar/' . $filename;
                    } else {
                        $error = 'Gagal mengunggah gambar.';
                    }
                }
            }

            if ($error === '') {
                $update = mysqli_prepare($conn, 'UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?, gambar=? WHERE id_barang=?');
                mysqli_stmt_bind_param($update, 'ssddisi', $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar, $id);
                if (mysqli_stmt_execute($update)) {
                    setFlash('Data barang berhasil diperbarui.');
                    header('Location: index.php?page=user/list');
                    exit;
                }
                $error = 'Gagal memperbarui data: ' . mysqli_error($conn);
            }
        }
    }
}
?>
<section class="panel narrow">
<h2>Ubah Barang</h2>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<label>Nama Barang</label><input type="text" name="nama" value="<?= e($item['nama']) ?>" required>
<label>Kategori</label>
<select name="kategori" required>
<?php foreach (['Komputer','Elektronik','Hand Phone'] as $kategori): ?>
<option value="<?= e($kategori) ?>" <?= $item['kategori'] === $kategori ? 'selected' : '' ?>><?= e($kategori) ?></option>
<?php endforeach; ?>
</select>
<label>Harga Jual</label><input type="number" name="harga_jual" min="0" step="0.01" value="<?= e($item['harga_jual']) ?>" required>
<label>Harga Beli</label><input type="number" name="harga_beli" min="0" step="0.01" value="<?= e($item['harga_beli']) ?>" required>
<label>Stok</label><input type="number" name="stok" min="0" value="<?= (int)$item['stok'] ?>" required>
<label>Ganti Gambar (opsional)</label><input type="file" name="file_gambar" accept=".jpg,.jpeg,.png,.webp">
<?php if (!empty($item['gambar'])): ?><p>Gambar saat ini: <img class="product-image" src="<?= e($item['gambar']) ?>" alt=""></p><?php endif; ?>
<button type="submit">Simpan Perubahan</button> <a class="button secondary" href="index.php?page=user/list">Batal</a>
</form>
</section>
