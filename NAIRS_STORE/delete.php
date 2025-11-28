<?php
require_once 'Database.php';
$database = new Database();

$id = $_GET['id'] ?? '';

$sql = "DELETE FROM barang WHERE id=:id";
$stmt = $database->conn->prepare($sql);
$stmt->bindParam(':id',$id);

if($stmt->execute()){
    header("Location: read.php?message=Data barang berhasil dihapus&type=success");
}else{
    header("Location: read.php?message=Gagal menghapus data&type=danger");
}
exit;
