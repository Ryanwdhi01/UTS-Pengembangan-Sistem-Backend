<?php
require_once 'Database.php';
$database = new Database();

$kode_barang = $_POST['kode_barang'];
$nama_barang = $_POST['nama_barang'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

// Cek duplikat kode_barang
$check = $database->conn->prepare("SELECT * FROM barang WHERE kode_barang=:kode_barang");
$check->bindParam(':kode_barang',$kode_barang);
$check->execute();

if($check->rowCount()>0){
    header("Location: form.html?message=Kode Barang '$kode_barang' sudah terdaftar&type=danger");
    exit;
}

$sql = "INSERT INTO barang (kode_barang,nama_barang,harga,stok) VALUES (:kode_barang,:nama_barang,:harga,:stok)";
$stmt = $database->conn->prepare($sql);
$stmt->bindParam(':kode_barang',$kode_barang);
$stmt->bindParam(':nama_barang',$nama_barang);
$stmt->bindParam(':harga',$harga);
$stmt->bindParam(':stok',$stok);

if($stmt->execute()){
    header("Location: read.php?message=Data barang berhasil disimpan&type=success");
}else{
    header("Location: form.html?message=Gagal menyimpan data barang&type=danger");
}
exit;
