<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Struk Pembelanjaan</title>
<link rel="stylesheet" href="style.css">

<script>
function addRow() {
    const table = document.getElementById('cart');
    const row = table.insertRow();
    row.innerHTML = `
        <td><input type='text' name='nama_barang[]' required></td>
        <td><input type='number' name='harga[]' required></td>
        <td><input type='number' name='qty[]' value='1' required></td>
        <td><button type='button' class='btn-danger' onclick='this.parentElement.parentElement.remove()'>Hapus</button></td>
    `;
}
</script>

</head>
<body>

<div class="container">

<h2>Aplikasi Cetak Struk Pembelanjaan</h2>

<form action="simpan.php" method="POST">

<table id="cart">
<tr>
    <th>Nama Barang</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Aksi</th>
</tr>
</table>

<button type="button" class="no-print" onclick="addRow()">Tambah Barang</button>
<br><br>
<button type="submit">Simpan Transaksi</button>

</form>

</div>

</body>
</html>
