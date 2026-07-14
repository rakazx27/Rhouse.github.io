<?php
//Include file koneksi ke database
include "koneksi.php";

$nama_pengguna=$_POST["nama_pengguna"];
//menerima nilai dari kiriman form pendaftaran
$username=$_POST["username"];
$password=$_POST["password"]; //untuk password digunakan enskripsi md5
$alamat=$_POST["alamat"];
$no_telepon=$_POST["no_telepon"];
$level=$_POST["level"];


//Menginput data ke tabel
  $host=mysqli_query($koneksi, "INSERT INTO tb_user (,nama_pengguna,username,password,alamat,no_telepon,level) VALUES('$nama_pengguna','$username','$password','$alamat','$no_telepon','$level')");

//Kondisi apakah berhasil atau tidak
  if ($host) 
  {
	echo "<script>
				alert('Anda Berhasil Registrasi !');
				document.location='login.php';
		  </script>";
  }
  else 
  {
	echo "<script>
				alert('Registrasi Anda Gagal !');
				document.location='register.php';
		  </script>";
  }

?>