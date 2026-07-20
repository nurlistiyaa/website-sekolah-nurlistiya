<?php
include 'koneksi.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link rel="stylesheet" type="text/css" href="assets/css/style.css">
  <title>Document</title>
</head>
<body BGCOLOR="">
  <div class="page-login">
    
    <div class="box box-login">

      <div class="box-header text-center">

        <h2><i><bim>Log in</bim></i></h2>

      </div>

      <div class="box-body">
        
      <?php
if(isset($_GET['msg'])){
  echo "<div class='alert alert-error'>".$_GET['msg']."</div>";
}
      ?>
        <form action="" method="POST">
          
          <div class="form-group">

            <label>Username</label>
            <input type="text" name="user" placeholder="Masukan Nama" class="input-control">

          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="pass" placeholder="Masukan sandi" class="input-control">
          </div>
          <input type="submit" name="submit" value="Login" class="btn">
          
        </form>
        <?php
if(isset($_POST['submit'])){
    $User = mysqli_real_escape_string($conn, $_POST['user']);
    $Pass = mysqli_real_escape_string($conn, $_POST['pass']);

    $cek = mysqli_query ($conn, "SELECT * FROM pengguna WHERE username = '".$User."'");
if(mysqli_num_rows($cek) > 0){
 $d = mysqli_fetch_object($cek);
 if(($Pass) == $d->password){

  $_SESSION ['status_login']= true;
  $_SESSION ['uid']         = $d->id;
  $_SESSION ['uname']       = $d->nama;
  $_SESSION ['ulevel']      = $d->level;

  echo "<script>window.location = 'admin/index.php'</script>";
}else{
  echo '<div class="alert alert-error">Password salah</div>';
}
}else{
  echo '<div class="alert alert-error">username tidak ditemukan</div>';
}

}

?>
      </div>
      
      <div class="box-footer text-center">
        <a href="index.php">halaman utama</a>
        
      </div>
    </div>
    
  </div>
</body>
</html>