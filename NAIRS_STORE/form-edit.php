<?php
require_once 'Database.php';
$database = new Database();

$id = $_GET['id'] ?? '';
$stmt = $database->conn->prepare("SELECT * FROM barang WHERE id=:id");
$stmt->bindParam(':id',$id);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$row){
    header("Location: read.php?message=Data tidak ditemukan&type=danger");
    exit;
}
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
    <h2>Nairs_store - Cek yang bener boi</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <div class="mb-3">
            <label class="form-label">Kode Barang</label>
            <input type="text" class="form-control" value="<?= $row['kode_barang'] ?>" readonly title="Kode Barang">
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="<?= $row['nama_barang'] ?>" placeholder="Masukkan Nama Barang" title="Nama Barang" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" step="0.01" name="harga" class="form-control" value="<?= $row['harga'] ?>" placeholder="Harga Barang" title="Harga Barang" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>" placeholder="Jumlah Stok" title="Stok Barang" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="read.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
