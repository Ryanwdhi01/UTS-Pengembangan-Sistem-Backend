<?php
require_once 'Database.php';
$database = new Database();

$id = $_POST['id'];
$nama_barang = $_POST['nama_barang'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$sql = "UPDATE barang SET nama_barang=:nama_barang, harga=:harga, stok=:stok WHERE id=:id";
$stmt = $database->conn->prepare($sql);
$stmt->bindParam(':nama_barang',$nama_barang);
$stmt->bindParam(':harga',$harga);
$stmt->bindParam(':stok',$stok);
$stmt->bindParam(':id',$id);

if($stmt->execute()){
    header("Location: read.php?message=Data barang berhasil diperbarui&type=success");
}else{
    header("Location: form-edit.php?id=$id&message=Gagal memperbarui data&type=danger");
}
exit;
