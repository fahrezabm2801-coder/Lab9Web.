<?php
require_once __DIR__ . '/../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !cekCsrf()) {
    http_response_code(400);
    setFlash('Permintaan hapus tidak valid.', 'error');
    header('Location: index.php?page=user/list');
    exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = mysqli_prepare($conn, 'DELETE FROM data_barang WHERE id_barang = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (mysqli_stmt_execute($stmt)) setFlash('Data barang berhasil dihapus.');
    else setFlash('Gagal menghapus data barang.', 'error');
} else {
    setFlash('ID barang tidak valid.', 'error');
}
header('Location: index.php?page=user/list');
exit;
