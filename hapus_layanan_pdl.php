<?php 

include('koneksi.php');

$id_pdl = $_GET['id_pdl'];

$hapus= mysqli_query($koneksi, "DELETE FROM tb_pdl WHERE id_pdl='$id_pdl'");

if($hapus)
	header('location: penjual_pdl.php');
else
	echo "Hapus data gagal";

?>