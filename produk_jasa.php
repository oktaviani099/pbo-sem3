<?php

//panggil file propertyconstant
require_once('./jasa.php');
require_once('./VirtualAccount.php');
require_once('./QRIS.php');

use pbo\Marketplace\jasa;
use pbo\Marketplace\VirtualAccount;
use pbo\Marketplace\Qris;

//object
$produk = new jasa ();

$produk->setkode('p0001')->setnama('laptop')->setharga(10000000)->setstok(5);

//hasil
echo "produk: ". $produk->getnama();
echo "<br/>";

echo "harga: ". $produk->getharga();
echo "<br/>";

echo "stok: ". $produk->getstok();
echo "<br/>";

echo "pajak: ". $produk->pajak()."%";
echo "<br/>";
echo "<br/>";
echo "total harga setelah pajak: Rp.". $produk->total();
echo "<br/>";
echo "metode pembayaran: ". $produk->payment(new VirtualAccount());

echo "<br/>";
echo "metode pembayaran: ". $produk->payment(new QRIS());