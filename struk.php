<?php
require_once 'koneksi.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($koneksi, "SELECT * FROM transaksi WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$transaksi = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare($koneksi, 
"SELECT b.nama_barang, b.harga, d.qty, d.subtotal 
 FROM detail_transaksi d 
 JOIN barang b ON d.id_barang=b.id 
 WHERE id_transaksi=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$detail = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Pembelanjaan</title>

<link rel="stylesheet" href="style.css">

<style>
/* CARD STRUK */
.struk-container {
    width: 350px;
    margin: 30px auto;
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    font-family: 'Inter', sans-serif;
}

.struk-header {
    text-align: center;
    margin-bottom: 10px;
    color: #3a7bd5;
    font-weight: 600;
    font-size: 18px;
}

.struk-line {
    border: none;
    border-top: 1px dashed #9bb7db;
    margin: 12px 0;
}

.item {
    margin-bottom: 10px;
    font-size: 14px;
}

.total {
    text-align: center;
    font-weight: 600;
    font-size: 16px;
    color: #3a7bd5;
}

/* Tombol print */
.print-btn {
    width: 100%;
    background: #4c8bf5;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 15px;
    font-size: 14px;
}

.print-btn:hover {
    background: #3a7ae0;
}

@media print {
    .print-btn {
        display: none;
    }
    body {
        background: white;
    }
}
</style>

</head>
<body>

<div class="struk-container">

    <div class="struk-header">STRUK PEMBELANJAAN</div>

    <p><strong>Tanggal:</strong> <?= $transaksi['tanggal'] ?></p>

    <hr class="struk-line">

    <?php while ($row = mysqli_fetch_assoc($detail)): ?>
    <div class="item">
        <strong><?= $row['nama_barang'] ?></strong><br>
        <?= $row['qty'] ?> x <?= number_format($row['harga'], 0, ',', '.') ?><br>
        <em>Subtotal:</em> <?= number_format($row['subtotal'], 0, ',', '.') ?>
    </div>
    <?php endwhile; ?>

    <hr class="struk-line">

    <div class="total">Total: <?= number_format($transaksi['total'], 0, ',', '.') ?></div>

    <button class="print-btn" onclick="window.print()">Print Struk</button>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>
