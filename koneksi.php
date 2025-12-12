<?php
define('HOST_NAME','localhost');
define('USER_NAME','root');
define('PASSWORD','');
define('DB_NAME','cetak_struk_pembelanjaan');

$koneksi = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);

if(!$koneksi) {
  die("Koneksi Gagal: ". mysqli_connect_error());
}
return $koneksi;
?>