<?php
require_once 'Database.php';
$database = new Database();

$keyword = $_GET['search'] ?? '';
if ($keyword) {
    $sql = "SELECT * FROM barang WHERE kode_barang LIKE :keyword OR nama_barang LIKE :keyword ORDER BY id ASC";
    $stmt = $database->conn->prepare($sql);
    $stmt->bindValue(':keyword', "%$keyword%");
} else {
    $sql = "SELECT * FROM barang ORDER BY id ASC";
    $stmt = $database->conn->prepare($sql);
}
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = $_GET['message'] ?? '';
$type = $_GET['type'] ?? 'success';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nairs Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Data Barang Nairs_store</h2>
    <?php if($message): ?>
        <div class="alert alert-<?= $type ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form class="d-flex mb-3" method="get" action="read.php">
        <input class="form-control me-2" type="search" name="search" placeholder="Cari kode atau nama barang" value="<?= htmlspecialchars($keyword) ?>" title="Cari kode atau nama barang">
        <button class="btn btn-outline-primary" type="submit">Search</button>
        <a href="form.html" class="btn btn-success ms-2">+ Tambah Barang</a>
    </form>
    <div class="card shadow p-4">
        <table class="table table-bordered table-hover text-center">
            <thead class="table-primary">
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if(empty($data)): ?>
                <tr>
                    <td colspan="5" class="text-muted">Tidak ada data.</td>
                </tr>
            <?php else: ?>
                <?php foreach($data as $row): ?>
                <tr>
                    <td><?= $row['kode_barang'] ?></td>
                    <td><?= $row['nama_barang'] ?></td>
                    <td><?= number_format($row['harga'],2) ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td>
                        <a href="form-edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
