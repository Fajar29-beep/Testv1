<?php

date_default_timezone_set("Asia/Jakarta");
$namaToko = "Minimarket Setya";
$lokasiToko = "Taraju Sari";
$namaKasir = "Fajar";
$tanggal = date ("d-m-Y H:i:s");
$noTransaksi = "TRX" .
date ("YmdHis");

$namaProduk1 = "Beras 5kg";
$hargaProduk1 = 75000;
$jumlahProduk1 = 3;

$namaProduk2 = "Minyak Goreng 1L";
$hargaProduk2 = 18000;
$jumlahProduk2 = 7;

$namaProduk3 = "Gula 1kg";
$hargaProduk3 = 14000;
$jumlahProduk3 = 2.5;

$namaProduk4 = "Daging 1Kg";
$hargaProduk4 = 50000;
$jumlahProduk4 = 5;

$namaProduk5 = "Tepung 1kg";
$hargaProduk5 = 17000;
$jumlahProduk5 = 1;

$namaProduk6 = "Mie Instan 1 Dus";
$hargaProduk6 = 104000;
$jumlahProduk6 = 2;

$totalProduk1 = $hargaProduk1 * $jumlahProduk1;
$totalProduk2 = $hargaProduk2 * $jumlahProduk2;
$totalProduk3 = $hargaProduk3 * $jumlahProduk3;
$totalProduk4 = $hargaProduk4 * $jumlahProduk4;
$totalProduk5 = $hargaProduk5 * $jumlahProduk5;
$totalProduk6 = $hargaProduk6 * $jumlahProduk6;

$totalBelanja = $totalProduk1 + $totalProduk2 + $totalProduk3 + $totalProduk4 + $totalProduk5 + $totalProduk6;

$diskon = 0;
$pajakPersen = 11;
$biayaPlastik = 2000;

$pajak = ($totalBelanja * $pajakPersen) / 100;
$setelahDiskon = $totalBelanja - $diskon;
$totalAkhir = $setelahDiskon + $pajak + $biayaPlastik;
$bayar = 1000000;
$kembalian = $bayar - $totalAkhir;


echo "<h2>$namaToko</h2>";
echo "Lokasi: $lokasiToko <hr>";
echo "Nama Kasir: $namaKasir <hr>";
echo "Tanggal Transaksi: $tanggal<hr>";
echo "Nomor Transaksi: $noTransaksi <hr>";

echo "Barang di Beli <br>";
echo " $namaProduk1 x($jumlahProduk1) =  Rp " . number_format($hargaProduk1, 0, ",", ".") ." <br>";
echo " $namaProduk2 x($jumlahProduk2) =  Rp " . number_format($hargaProduk2, 0, ",", ".") ." <br>";
echo " $namaProduk3 x($jumlahProduk3) =  Rp " . number_format($hargaProduk3, 0, ",", ".") ." <br>";
echo " $namaProduk4 x($jumlahProduk4) =  Rp " . number_format($hargaProduk4, 0, ",", ".") ." <br>";
echo " $namaProduk5 x($jumlahProduk5) =  Rp " . number_format($hargaProduk5, 0, ",", ".") ." <br>";
echo " $namaProduk6 x($jumlahProduk6) =  Rp " . number_format($hargaProduk6, 0, ",", ".") ." <br>";

echo "<hr>";
echo "Total Belanja: Rp " . number_format($totalBelanja, 0, ",", ".") ." <br>";
echo "Diskon: Rp " . number_format($diskon, 0, ",", ".") ." <br>";
echo "Pajak (11%): Rp " . number_format($pajak, 0, ",", ".") ." <br>";
echo "<strong>Total Akhir: Rp " . number_format($totalAkhir, 0, ",", ".") ." </strong><hr>";
echo "Bayar: Rp " . number_format($bayar, 0, ",", ".") ." <br>";
echo "Kembalian: Rp " . number_format($kembalian, 0, ",", ".") ." <br>";

?>
