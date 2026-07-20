<?php include'header.php'?>

    <div class="content">

        <div class="container">
        
            <div class="box">
    
               <div class="box-header">
              Pengguna
               </div>
               <div class="box-body">

               UBAH PASSWORD
               <form action="" method="POST">

<div class="form-group">
<label>Password</label>
<input type="password" name="pass1" placeholder="Password" class="input-control" required>
</div>

<div class="form-group">

<label>Konfirmasi password</label>

<input type="password" name="pass2" placeholder="Ketik ulang password" class="input-control" required>
</div>



<button type="button" class="btn" onclick="window.location='pengguna.php'">Kembali</button>
<input type="submit" name="submit" value="Ubah Password" class="btn btn-magenta" >
               </form>
               <?php

               if(isset($_POST['submit'])){

                $pass1 =addslashes($_POST['pass1']);
                $pass2 =addslashes($_POST['pass2']);
                $currdate = date('Y-m-d H:i:s');
               
$update = mysqli_query($conn, "UPDATE pengguna SET
password = '".$pass1."',
updated_at = '".$currdate."'
WHERE  id = '".$_SESSION['uid']."'
");
                
if($pass2 != $pass1){
    echo'<div class="alert alert-error"> Ulangi password tidak sama</div>';
}
else{

if($update){
                 echo '<div class="alert alert-success">Ubah password berhasil</div>';

                }else{
                    echo'Gagal mengganti password'.mysqli_error($conn);
                }
}

                
               }
               ?>
               </div>
          </div>

       </div>

    </div>
    <?php include'footer.php'?>