<?php 
session_start();

if (!isset($_SESSION['login_user'])) {
	
	header('location:login.php');
}else{}
?>

<!DOCTYPE html>
<html>
<head>
	<title>MENU HOME</title>
	<link rel="stylesheet" type="text/css" href="style_admin.css">
</head>
<body>

<!--awal header -->

	<header>
		<div class="fcontainer">
			<nav class="wrapper">
				<div class="brand">
					<h3 class="firstname"><img src="images/rhouse.png" width="50"></h3>
					<h3 class="midname">r.House</h3>
					<h3 class="lastname">corp</h3>
				</div>

				<ul class="navigation">
					<li><a href="user.php">home</a></li>
					<li><a href="#about">about</a></li>
					<li><a href="pembeli_pdl.php">produk dan layanan</a></li>
					<li><a href="pesanan_pembeli.php">pesanan</a></li>
					<li><a href="contact_user.php">contact</a></li>
					<li><a href="logout.php" class="active">logout</a></li>
				</ul>
				</div>
				</nav>
			</div>
	</header>
<!-- akhir header -->

<!-- awal isi -->

<!-- banner -->
	<section class="banner">
		<h2><marquee>WELCOME TO MY WEBSITE</marquee></h2>
	</section>

	<!-- about -->
	<section class="about" style="margin-left: 10px; margin-right: 10px;" id="about">
		<div class="container">
			<h3>ABOUT</h3>
			<p> R.House Corporation is a company engaged in <strong>marketing and services</strong>, this company will later open branches so that it can move to remote areas such as housing so that it can reach consumers from both high and low class


			(R.House Corporation adalah perusahaan yang bergerak dibidang <strong>marketing maupun jasa</strong>, perusahaan ini nantinya akan membuka cabang sehingga bisa bergerak di daerah terpencil seperti perumahan sehingga bisa mencapai konsumen baik dari kalangan atas maupun bawah)</p>
		</div>
	</section>

<!-- akhir isi -->

<!-- awal footer -->

<hr class="footer">
      <div class="container">
        <div class="row footer-body">
          <div class="col-md-6">
          <div class="copyright" style="margin-top: 20px; margin-left: 10px;">
            <strong>Copyright</strong> <i class="far fa-copyright"></i> 2023 -  Designed by Raka</p>
          </div>
          </div>

          <div class="col-md-6 d-flex justify-content-end">
          <div class="icon-contact" style="float: right; margin-right: 20px; margin-bottom: 3s0px;">
          <label class="font-weight-bold">Follow Us </label>
          <a href="https://wa.me/6281286413845?text=Assalamu'alaikum permisi saya ..." target="_blank"><img src="images/wa.jpg" style="width: 25px; margin-left: 10px; margin-right: 10px;"></a>
          <a href="https://web.facebook.com/profile.php?id=100019113551838&locale=id_ID" target="_blank"><img src="images/fb.png" class="mr-3 ml-4" data-toggle="tooltip" title="Facebook" style="margin-right: 10px;"></a>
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