<?php

require_once('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\Virtualaccount;
use Pbo\Marketplace\Qris; 

//object
$produk = new Jasa();

$produk->setKode('P0001')
       ->setNama('Laptop')
       ->setHarga(10000000)
       ->setStok(5);

//hasil
echo "Produk: ". $produk->getNama();
echo "<br/>";

echo "Harga: Rp.". $produk->getHarga();
echo "<br/>";

echo "Stok: ". $produk->getStok();
echo "<br/>";

echo "Pajak: ". $produk->pajak(). "%";
echo "<br/>";

echo "Total Harga Setelah Pajak: Rp". $produk->total();
echo "<br/>";

echo "Metode pembayaran: ".$produk->payment(new Qris());
echo "<br/>";
echo "Metode pembayaran: ".$produk->payment(new VirtualAccount());