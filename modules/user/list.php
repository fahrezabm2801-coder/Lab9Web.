<?php
require_once __DIR__ . '/../../config/database.php';

$sql = 'SELECT * FROM data_barang ORDER BY id_barang DESC';
$result = mysqli_query($conn, $sql);
if (!$result) {
    die('Query data barang gagal: ' . e(mysqli_error($conn)));
}
?>
<section class="panel">
<div class="section-heading">
    <h2>Data Barang</h2>
    <a class="button" href="index.php?page=user/add">+ Tambah Barang</a>
</div>
<p>Data diambil dari database <strong>latihan1</strong>, tabel <strong>data_barang</strong>.</p>
<div class="table-wrap"><table>
<thead><tr><th>Gambar</th><th>Nama Barang</th><th>Kategori</th><th>Harga Jual</th><th>Harga Beli</th><th>Stok</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (mysqli_num_rows($result) === 0): ?>
<tr><td colspan="7">Belum ada data barang.</td></tr>
<?php else: while ($row = mysqli_fetch_assoc($result)): ?>
<tr>
<td>
<?php if (!empty($row['gambar'])): ?>
<img class="product-image" src="<?= e((str_starts_with($row['gambar'], 'gambar/') ? $row['gambar'] : 'gambar/' . $row['gambar'])) ?>" alt="<?= e($row['nama']) ?>">
<?php else: ?><span class="muted">Tidak ada gambar</span><?php endif; ?>
</td>
<td><?= e($row['nama']) ?></td>
<td><?= e($row['kategori']) ?></td>
<td><?= e(formatRupiah((float)$row['harga_jual'])) ?></td>
<td><?= e(formatRupiah((float)$row['harga_beli'])) ?></td>
<td><?= (int)$row['stok'] ?></td>
<td class="actions">
<a href="index.php?page=user/edit&id=<?= (int)$row['id_barang'] ?>">Ubah</a>
<form method="post" action="index.php?page=user/delete" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="id" value="<?= (int)$row['id_barang'] ?>">
<button class="link-danger" type="submit">Hapus</button>
</form>
</td>
</tr>
<?php endwhile; endif; ?>
</tbody></table></div>
</section>
