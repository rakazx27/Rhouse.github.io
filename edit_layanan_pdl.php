<?php 
session_start();

if (empty($_SESSION['username'])) {
  
  header('location:login.php');
}else{}


include('koneksi.php');

$id_pdl = $_GET['id_pdl'];

$ambil = mysqli_query($koneksi, "SELECT * FROM tb_pdl WHERE id_pdl='$id_pdl'");
$result = mysqli_fetch_all($ambil, MYSQLI_ASSOC);

?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags --> 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" type="text/css" href="style_pdl.css">

    <style type="text/css">
      body{
        background-color: #222;
      }

      .container{
        background-color: deepskyblue;
        border-radius: 10px;
      }

      form{
        background-color: white;
      }
    </style>
    <title>Form Edit Menu</title>
  </head>
  <body>
 
 <!-- Form Registrasi -->
  <div class="container">
    <h3 class="text-center mt-3 mb-5">SILAHKAN EDIT LAYANAN</h3>
    <div class="card p-5 mb-5">
      <form method="POST" action="aksi_edit_pdl.php" enctype="multipart/form-data">
        <div class="form-group">
          <label for="menu1">Nama Layanan</label>
          <input type="hidden" name="id_pdl" value="<?php echo $result[0]['id_pdl'] ?>">
          <input type="text" class="form-control" id="menu1" name="nama_pdl" value="<?php echo $result[0]['nama_pdl'] ?>">
        </div>
        <div class="form-group">
          <label for="#">Jenis Layanan</label>
          <div class="form-check">
            <label class="form-check-label">
              <input type="radio" class="form-check-input" name="jenis_layanan" value="Produk">Produk 
            </label>
          </div>
          <div class="form-check">
            <label class="form-check-label">
              <input type="radio" class="form-check-input" value="Jasa" name="jenis_layanan">Jasa
            </label>
          </div>
         </div>
        <div class="form-group">
          <label for="stok1">Stok</label>
          <input type="text" class="form-control" id="stok1" name="stok" value="<?php echo $result[0]['stok'] ?>">
        </div>
        <div class="form-group">
          <label for="harga1">Harga Layanan</label>
          <input type="text" class="form-control" id="harga1" name="harga" value="<?php echo $result[0]['harga'] ?>">
        </div>
        <div class="form-group">
          <label for="gambar">Foto Layanan</label>
          <input type="file" class="form-control-file border" id="gambar" name="gambar">
        </div><br>
        <button type="submit" class="btn btn-success" name="tambah">Edit</button>
        <button type="button" class="btn btn-primary" name="kembali"><a href="penjual_pdl.php" 
          style="color: white;
          text-decoration: none;
        ">Kembali</a></button>

  </div>
  </div>
  <!-- Akhir Form Registrasi --> 


  

    
  </body>
</html>