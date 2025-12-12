<?php
$koneksi = require_once 'koneksi.php';

$nama = $_POST['nama_barang'];
$harga = $_POST['harga'];
$qty = $_POST['qty'];

$total = 0;
foreach ($harga as $i => $h) {
    $total += $h * $qty[$i];
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi (tanggal, total) VALUES (NOW(), ?)");
mysqli_stmt_bind_param($stmt, "d", $total);
mysqli_stmt_execute($stmt);
$id_transaksi = mysqli_insert_id($koneksi);
mysqli_stmt_close($stmt);

$stmt_barang = mysqli_prepare($koneksi, "INSERT INTO barang (nama_barang, harga) VALUES (?, ?)");
$stmt_detail = mysqli_prepare($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_barang, qty, subtotal) VALUES (?, ?, ?, ?)");

foreach ($nama as $i => $n) {
    $h = $harga[$i];
    $q = $qty[$i];
    $sub = $h * $q;

    // Insert barang
    mysqli_stmt_bind_param($stmt_barang, "sd", $n, $h);
    mysqli_stmt_execute($stmt_barang);
    $id_barang = mysqli_insert_id($koneksi);

    // Insert detail transaksi
    mysqli_stmt_bind_param($stmt_detail, "iiid", $id_transaksi, $id_barang, $q, $sub);
    mysqli_stmt_execute($stmt_detail);
}

mysqli_stmt_close($stmt_barang);
mysqli_stmt_close($stmt_detail);
mysqli_close($koneksi);

header("Location: struk.php?id=" . $id_transaksi);
?>