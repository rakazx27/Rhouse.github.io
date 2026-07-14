<?php 
session_start();

$id_pdl = $_GET['id_pdl'];

if (isset($_SESSION['pesanan'][$id_pdl]))
{
	$_SESSION['pesanan'][$id_pdl]+=1;
}

else 
{
	$_SESSION['pesanan'][$id_pdl]=1;
}

echo "<script>alert('Produk telah masuk ke pesanan anda');</script>";
echo "<script>location= 'pesanan_pembeli.php'</script>";

 ?>