<?php 
session_start();
 
$id_pdl = $_GET["id_pdl"];

unset($_SESSION["pesanan"][$id_pdl]);

echo "<script>alert('Produk telah dihapus');</script>"; 
echo "<script>location= 'pesanan_pembeli.php'</script>";


?>