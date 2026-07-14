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
        background-color: red;
        border-radius: 10px;
      }

      form{
        background-color: white;
      }

    </style>
    <title>Form Tambah PDL</title>
  </head>
  <body>
 
 <!-- Form Registrasi -->
  <div class="container">
    <h3 class="text-center mt-3 mb-5">SILAHKAN TAMBAH LAYANAN</h3>
    <div class="card p-5 mb-5">
      <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
          <label for="menu1">Nama Produk Atau Layanan</label>
          <input type="text" class="form-control" id="menu1" name="nama_pdl">
        </div>
        <div class="form-group">
          <label for="#">Jenis Layanan</label>
          <div class="form-check">
            <label class="form-check-label">
              <input type="radio" class="form-check-input" value="Produk" name="jenis_pdl" checked>Produk 
            </label>
          </div>
          <div class="form-check">
            <label class="form-check-label">
              <input type="radio" class="form-check-input" value="Jasa" name="jenis_pdl">Jasa
            </label>
          </div>
         </div>
        <div class="form-group">
          <label for="stok1">Stok</label>
          <input type="text" class="form-control" id="stok1" name="stok">
        </div>
        <div class="form-group">
          <label for="harga1">Harga Layanan</label>
          <input type="text" class="form-control" id="harga1" name="harga">
        </div>
        <div class="form-group">
          <label for="gambar">Foto Layanan</label>
          <input type="file" class="form-control-file border" id="gambar" name="gambar">
        </div><br>
        <button type="submit" class="btn btn-success" name="tambah">Tambah</button>
        <button type="reset" class="btn btn-danger" name="reset">Hapus</button>
        <button type="button" class="btn btn-primary" name="kembali"><a href="penjual_pdl.php" style="color: white;">Kembali</a></button>


      </form>

      <?php 
  if(isset($_POST['tambah'])){
    $nama = $_POST['nama_pdl'];
    $jenis = $_POST['jenis_pdl'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $nama_file = $_FILES['gambar']['name'];
    $source = $_FILES['gambar']['tmp_name'];
    $folder = './upload/';

    move_uploaded_file($source, $folder.$nama_file);
    $insert = mysqli_query($koneksi, "INSERT INTO tb_pdl VALUES (NULL, '$nama', '$jenis', '$stok', '$harga', '$nama_file')");

    if($insert){
      header("location: penjual_pdl.php");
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