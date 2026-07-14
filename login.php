<?php 
include 'koneksi.php';
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Animated Login R.House</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
    />

    <link rel="stylesheet" type="text/css" href="login.css">
  </head>
  <body>
    <form method="POST" action="" class="login_form_container">
      <div class="login_form">
        <h2>RHOUSE_CORP LOGIN</h2>
        <div class="input_group">
          <i class="fa fa-user"></i>
          <input
            type="text" name="username"
            placeholder="username"
            class="input_text"/>
        </div>
        <div class="input_group">
          <i class="fa fa-unlock-alt"></i>
          <input
            type="password" name="password"
            placeholder="password"
            class="input_text"/>
        </div>
          <button type="submit" name="submit" class="button_group" id="login_button">Login</button>
          <button class="button_register" style="margin-top: 20px;"><a href="register.php" style="color: #00ccff; padding: 10px; text-decoration: none;">Register</a></button>
        </div>
      </div>
  </form>

     <?php 
        if(isset($_POST['submit'])) {
          $user = $_POST['username'];
          $pass = $_POST['password'];

          // Query untuk memilih tabel
          $cek_data = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username = '$user' AND password = '$pass'");
          $hasil = mysqli_fetch_array($cek_data);
          $level = $hasil['level'];
          $login_user = $hasil['username'];
          $row = mysqli_num_rows($cek_data);

          // Pengecekan Kondisi Login Berhasil/Tidak
            if ($row > 0) {
                session_start();   
                $_SESSION['login_user'] = $login_user;

                if ($level == 'admin') {
                  header('location: admin.php');

                }elseif ($level == 'user') {
                  header('location: user.php'); 
                }
            }else{
                header("location: login.php");
            }
        }
       ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="login.js"></script>
  </body>
</html>
