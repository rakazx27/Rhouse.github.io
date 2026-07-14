<?php 
session_start();

if (empty($_SESSION['login_user'])) {
  
  header('location:login.php');
}else{}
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

    </style>
    <title>Penjual PDL</title>
  </head>
  <body>
  

  <!-- Menu -->
  <a href="tambah_layanan_pdl.php" class="btn btn-success mt-3">TAMBAH DAFTAR MENU</a>

      <div class="container">
        <button type="button" class="btn btn-primary" name="kembali" style="margin-left:98%;"><a href="admin.php" 
          style="color: white;
          text-decoration: none;
        ">Kembali</a></button>
        <div class="row">


          <?php 

          include('koneksi.php');

          $query = mysqli_query($koneksi, 'SELECT * FROM tb_pdl');
          $result = mysqli_fetch_all($query, MYSQLI_ASSOC);
            

          ?>

          <?php foreach($result as $result) : ?>

          <div class="col-md-3 mt-4">
            <div class="card brder-dark">
              <img src="upload/<?php echo $result['gambar'] ?>" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title font-weight-bold"><?php echo $result['nama_pdl'] ?></h5>
                <label class="card-text harga"><strong>Rp.</strong> <?php echo number_format($result['harga']); ?></label><br>
                <a href="edit_layanan_pdl.php?id_pdl=<?php echo $result['id_pdl']  ?>" class="btn btn-primary btn-sm btn-block">EDIT</a>

                <a href="hapus_layanan_pdl.php?id_pdl=<?php echo $result['id_pdl']  ?>" class="btn btn-danger btn-sm btn-block text-light">HAPUS</a>
              </div>
            </div>
          </div>
              <?php endforeach; ?>

            </div>
          </div>
<div style="padding-bottom: 50px;"></div>
  <!-- Akhir Menu -->

<!-- awal footer -->

<hr class="footer">
      <div class="container" style="color: #fff;">
        <div class="row footer-body">
          <div class="col-md-6">
          <div class="copyright" style="margin-top: 20px; margin-left: 10px;">
            <strong>Copyright</strong> <i class="far fa-copyright"></i> 2023 -  Designed by Raka</p>
          </div>
          </div>

          <div class="col-md-6 d-flex justify-content-end">
          <div class="icon-contact" style="float: right; margin-right: 20px; margin-bottom: 3s0px;">
          <label class="font-weight-bold">Follow Us </label>
          <a href="https://wa.me/6281286413845?text=Assalamu'alaikum permisi saya ..." target="_blank"><img src="images/wa.jpg" style="width: 25px; margin-left: 10px;"></a>
          <a href="https://web.facebook.com/profile.php?id=100019113551838&locale=id_ID" target="_blank"><img src="images/fb.png" class="mr-3 ml-4" data-toggle="tooltip" title="Facebook" style="margin-right: 10px;"></a>
          <a href="https://www.instagram.com/zxr276_" target="_blank"><img src="images/ig.png" class="mr-3" data-toggle="tooltip" title="Instagram"></a>
        </div>
          </div>
        </div>
      </div>

  <footer style="margin-top: 20px; margin-left: 10px; margin-bottom: 20px;">
    <div class="container" style="color: #fff;">
      <small>Copyright 2023 - Raka Andika Putra, All Rights Reserved.</small>
    </div>
  </footer>

<!-- akhir footer -->





 
  </body>
</html>
