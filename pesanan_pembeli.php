<?php  
include('koneksi.php');
    session_start();
      if(!isset($_SESSION['login_user'])) {
        header("location: login.php");
      }else{
?>
<?php 
if(empty($_SESSION["pesanan"]) OR !isset($_SESSION["pesanan"]))
{
  echo "<script>alert('Pesanan kosong, Silahkan Pesan dahulu');</script>";
  echo "<script>location= 'pembeli_pdl.php'</script>";
}
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" type="text/css" href="style_pdl.css">
    <title>Pesanan Pembeli</title>
  </head>
  <body>
 
 <div><button type="button" class="btn btn-primary" name="kembali" style="margin-left:90%; margin-top: 2%;" ><a href="user.php" 
          style="color: white;
          text-decoration: none;
        ">Kembali</a></button></div>
  <!-- Menu -->
    <div class="container">
      <div class="judul-pesanan mt-5">
       
        <h3 class="text-center font-weight-bold">PESANAN ANDA</h3>
        
      </div>
      <table class="table table-bordered" id="example">
        <thead class="thead-light">
          <tr>
            <th scope="col">No</th>
            <th scope="col">Nama Pesanan</th>
            <th scope="col">Harga</th>
            <th scope="col">Jumlah</th>
            <th scope="col">Subharga</th>
            <th scope="col">Opsi</th>
          </tr>
        </thead>
        <tbody>
            <?php $nomor=1; ?>
            <?php $totalbelanja = 0; ?>
            <?php foreach ($_SESSION["pesanan"] as $id_pdl => $jumlah) : ?>

            <?php 
              include('koneksi.php');
              $ambil = mysqli_query($koneksi, "SELECT * FROM tb_pdl WHERE id_pdl='$id_pdl'");
              $pecah = $ambil -> fetch_assoc();
              $subharga = $pecah["harga"]*$jumlah;
            ?>
          <tr>
            <td><?php echo $nomor; ?></td>
            <td><?php echo $pecah["nama_pdl"]; ?></td>
            <td>Rp. <?php echo number_format($pecah["harga"]); ?></td>
            <td><?php echo $jumlah; ?></td>
            <td>Rp. <?php echo number_format($subharga); ?></td>
            <td>
              <a href="hapus_pesanan.php?id_pdl=<?php echo $id_pdl ?>" class="badge badge-danger">Hapus</a>
            </td>
          </tr>
            <?php $nomor++; ?>
            <?php $totalbelanja+=$subharga; ?>
            <?php endforeach ?>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="4">Total Belanja</th>
            <th colspan="2">Rp. <?php echo number_format($totalbelanja) ?></th>
          </tr>
        </tfoot>
      </table>
      <table> 
          <form> 
              <tr>  
                  <th>  </th>
              </tr>
          </form>
      </table><br>
      <form method="POST" action="">
         <div class="form-group">
          <label for="nama_pemesan">Nama Anda</label>
          <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan" required>
        </div>
        <div class="form-group">
          <label for="nomor_pemesan">Nomor HP Anda</label>
          <input type="number" class="form-control" id="nomor_pemesan" name="nomor_pemesan" required>
        </div> 
         <div class="form-group">
          <label for="alamat_pemesan">Alamat Tujuan</label>
          <input type="text" class="form-control" id="alamat_pemesan" name="alamat_pemesan" required>
        </div>
    <div><label for="metode_pembayaran">Metode Pembayaran</label>
    <select name="metode_pembayaran" class="form-control" required>
    <option value="PILIH">PILIH</option>
    <option value="BANK BCA">BANK BCA</option>
    <option value="BANK BRI">BANK BRI</option>
    <option value="BANK MANDIRI">BANK MANDIRI</option>
    <option value="BANK SYARIAH">BANK SYARIAH</option>
    <option value="DANA">DANA</option>
    <option value="OVO">OVO</option>
    <option value="PAYPAL">PAYPAL</option>
    </select>
      </div>  
       <div><label for="status_pembayaran">Stasus Pembayaran</label>
    <select name="status_pembayaran" class="form-control" required style="margin-bottom: 3%">
    <option value="BELUM">BELUM</option>
    <option value="SUDAH">SUDAH</option>
    </select>
      </div>  
      
        <a href="pembeli_pdl.php" class="btn btn-primary btn-sm">Lihat Menu</a>
        <button type="submit" class="btn btn-success btn-sm" name="konfirm">Konfirmasi Pesanan</button>
      </form>        

      <?php 
      if(isset($_POST['konfirm'])) {
          $tanggal_pemesanan=date("Y-m-d");
          $nama_pemesan= $_POST['nama_pemesan'];
          $nomor_pemesan=$_POST['nomor_pemesan'];
          $alamat_pemesan = $_POST['alamat_pemesan'];
          $metode_pembayaran=$_POST['metode_pembayaran'];
          $status_pembayaran = $_POST ['status_pembayaran'];
          // Menyimpan data ke tabel pemesanan
          $insert = mysqli_query($koneksi, "INSERT INTO pemesanan (tanggal_pemesanan, total_belanja) VALUES ('$tanggal_pemesanan', '$totalbelanja')");

          // Mendapatkan ID barusan
          $id_terbaru = $koneksi->insert_id;

          // Menyimpan data ke tabel pemesanan produk
          foreach ($_SESSION["pesanan"] as $id_menu => $jumlah)
          {
            $insert = mysqli_query($koneksi, "INSERT INTO pemesanan_produk (id_pemesanan,nama_pemesan, nomor_pemesan, alamat_pemesan, metode_pembayaran, status_pembayaran, id_pdl, jumlah) 
              VALUES ('$id_terbaru','$nama_pemesan','$nomor_pemesan', '$alamat_pemesan', '$metode_pembayaran', '$status_pembayaran', '$id_pdl', '$jumlah') ");
          }          

          // Mengosongkan pesanan
          unset($_SESSION["pesanan"]);

          // Dialihkan ke halaman nota
          echo "<script>alert('Pemesanan Sukses!');</script>";
          echo "<script>location= 'pembeli_pdl.php'</script>";
      }
      ?>
    </div>
    
  <!-- Akhir Menu -->
    

  <!-- Awal Footer -->
      <hr class="footer">
      <div class="container">
        <div class="row footer-body">
          <div class="col-md-6">
          <div class="copyright">
            <strong>Copyright</strong> <i class="far fa-copyright"></i> 2023 -  Designed by Raka</p>
          </div>
          </div>

          <div class="col-md-6 d-flex justify-content-end">
          <div class="icon-contact">
          <label class="font-weight-bold">Follow Us </label>
          <a href="https://wa.me/6281286413845?text=Assalamu'alaikum permisi saya ..."><img src="images/wa.jpg" style="width: 25px; margin-left: 10px;"></a>
          <a href="https://web.facebook.com/profile.php?id=100019113551838&locale=id_ID" style="margin-right: 10px;"><img src="images/fb.png" class="mr-3 ml-4" data-toggle="tooltip" title="Facebook"></a>
          <a href="https://www.instagram.com/zxr276_"><img src="images/ig.png" class="mr-3" data-toggle="tooltip" title="Instagram"></a>
        </div>
          </div>
        </div>
      </div>
  <!-- Akhir Footer -->




  </body>
</html>
<?php } ?>