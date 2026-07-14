<?php 
include 'koneksi.php';
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags --> 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="style_pdl.css">
    
    <style type="text/css">
      body{
        background-color: #222;
      }

      .container{
        background-color:#0c1022;
        border-radius: 10px;
      }
        h3{
          color: white
        }
      form{
        background-color: white;
      }

    </style>
    <title>Form Register </title>
  </head>
  <body>
 
 <!-- Form Registrasi -->
  <div class="container">
    <h3 class="text-center mt-3 mb-5">FORM REGISTER</h3>
    <div class="card p-5 mb-5">
      <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
          <label for="nama_pengguna">Nama </label>
          <input type="text" class="form-control" id="nama_pengguna" name="nama_pengguna" required>
        </div>
        <div class="form-group">
          <label for="username">username</label>
          <input type="text" class="form-control" name="username" required> 
          </div>
        <div class="form-group">
          <label for="password">password</label>
          <input type="password" class="form-control" name="password" required> 
        </div>
        <div class="form-group">
          <label for="alamat">alamat</label>
          <input type="text" class="form-control" name="alamat" required> 
        </div>
        <div class="form-group">
          <label for="no_telepon">no</label>
          <input type="text" class="form-control" id="no_telepon" name="no_telepon" required>
        </div>
        <div class="form-group">
          <label for="level">status</label>
          <input type="text" class="form-control" id="level" name="level" required>
        </div>
      <br>
        <button type="submit" class="btn btn-success" name="tambah">Tambah</button>
        <button type="reset" class="btn btn-danger" name="reset">Hapus</button>
        <button type="button" class="btn btn-primary" name="kembali"><a href="penjual_pdl.php" style="color: white;">Kembali</a></button>


      </form>

      <?php 
  if(isset($_POST['tambah'])){
    $nama_pengguna = $_POST['nama_pengguna'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $alamat = $_POST['alamat'];
    $no_telepon =$_POST['no_telepon'];
    $level = $_POST ['level'];
    
    $insert = mysqli_query($koneksi, "INSERT INTO tb_user VALUES (NULL, '$nama_pengguna', '$username','$password', '$alamat', '$no_telepon', '$level')");

    if($insert){
      header("location: login.php");
    }
    else {
      echo "Maaf, terjadi kesalahan saat mencoba menyimpan data ke database";
    }
  }

   ?>

  </div>
  </div>
  <!-- Akhir Form Registrasi -->


  

   
   
  </body>
</html>