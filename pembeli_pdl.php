<?php 
    session_start();
      if(!isset($_SESSION['login_user'])) {
        header("location: login.php");
      }else{
?>

<!doctype html> 
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

   
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="style_pdl.css">
    <title>Pembeli</title>

    <style type="text/css">
        body{
        background-color: #222;
      }
      h3{
        color: white;
        text-align: center;
        background-color: red;
        border-radius: 5px;
        padding-top: 5px;
        padding-bottom: 5px;
        margin-top: 5px;
      }
      small{
        color: white;
      }
    </style>
  </head>
  <body>
  
  <!-- Menu -->
      <div class="container">
        <h3>Daftar Produk Dan Layanan</h3>
        <button type="button" class="btn btn-primary" name="kembali" style="margin-left:98%; margin-top: 2%;" ><a href="user.php" 
          style="color: white;
          text-decoration: none;
        ">Kembali</a></button>
        <div class="row mt-3">

          <?php 

          include('koneksi.php');

          $query = mysqli_query($koneksi, 'SELECT * FROM tb_pdl ');
          $result = mysqli_fetch_all($query, MYSQLI_ASSOC);
            

          ?>

          <?php foreach($result as $result) : ?>

          <div class="col-md-3 mt-4">
            <div class="card brder-dark">
              <img src="upload/<?php echo $result['gambar'] ?>" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title font-weight-bold"><?php echo $result['nama_pdl'] ?></h5>
               <label class="card-text harga"><strong>Rp.</strong> <?php echo number_format($result['harga']); ?></label><br>
                <a href="beli.php?id_pdl=<?php echo $result['id_pdl']; ?>" class="btn btn-success btn-sm btn-block ">BELI</a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
         </div> 
      </div>
  <!-- Akhir Menu -->

 <!-- awal footer -->

<hr class="footer">
      <div class="container">
        <div class="row footer-body">
          <div class="col-md-6">
          <div class="copyright" style="margin-top: 20px; margin-left: 10px; color: #fff;">
            <strong>Copyright</strong> <i class="far fa-copyright"></i> 2023 -  Designed by Raka</p>
          </div>
          </div>

          <div class="col-md-6 d-flex justify-content-end">
          <div class="icon-contact" style="float: right; margin-right: 20px; margin-bottom: 30px;">
          <label class="font-weight-bold" style="color: #fff; margin-right: 10px;"  >Follow Us </label>
          <a href="https://wa.me/6281286413845?text=Assalamu'alaikum permisi saya ..." target="_blank"><img src="images/wa.jpg" style="width: 25px;"></a>
          <a href="https://web.facebook.com/profile.php?id=100019113551838&locale=id_ID" target="_blank" style="margin-right: 10px;"><img src="images/fb.png" class="mr-3 ml-4" data-toggle="tooltip" title="Facebook"></a>
          <a href="https://www.instagram.com/zxr276_" target="_blank"><img src="images/ig.png" class="mr-3" data-toggle="tooltip" title="Instagram"></a>
        </div>
          </div>
        </div>
      </div>

  <footer style="margin-top: 20px; margin-left: 10px; margin-bottom: 20px;">
    <div class="container">
      <small>Copyright 2023 - Raka Andika Putra, All Rights Reserved.</small>
    </div>
  </footer>

<!-- akhir footer -->





   
  </body>
</html>
<?php } ?>