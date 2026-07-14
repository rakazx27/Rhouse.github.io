 <?php 

include('koneksi.php');

$id_pdl = $_POST['id_pdl'];
$nama_pdl = $_POST['nama_pdl'];
$jenis_pdl = $_POST['jenis_pdl'];
$stok = $_POST['stok'];
$harga = $_POST['harga'];
$nama_file = $_FILES['gambar']['name'];
$source = $_FILES['gambar']['tmp_name'];
$folder = './upload/';

move_uploaded_file($source, $folder.$nama_file);
$edit = mysqli_query($koneksi, "UPDATE tb_pdl SET nama_pdl='$nama_pdl', jenis_pdl='$jenis_pdl', stok='$stok', harga='$harga', gambar='$nama_file' WHERE id_pdl='$id_pdl' ");

if($edit)
	header('location: penjual_pdl.php');
else
	echo "Edit PDL Gagal";


 ?>