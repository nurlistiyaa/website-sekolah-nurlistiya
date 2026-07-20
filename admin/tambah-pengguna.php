<?php include'header.php'?>
    <div class="content">

        <div class="container">
        
            <div class="box">
    
               <div class="box-header">
              Pengguna
               </div>
               <div class="box-body">

               Tambah Pengguna
               <form action="" method="POST">

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama" placeholder="masukan nama anda" class="input-control" required>
</div>
<div class="form-group">
<label>Usename</label>
<input type="text" name="username" placeholder="masukan nama anda" class="input-control" required>
</div>
<div class="form-group">
<label>Level</label>
<select name="level" class="input-control" required>
    <option value="">Pilih</option>
    <option value="Super Admin">Super admin</option>
    <option value="Admin">Admin Biasa</option>
   
</select>
</div>

<button type="button" class="btn" onclick="window.location='pengguna.php'">Kembali</button>
<input type="submit" name="submit" value="simpan" class="btn btn-magenta" >
               </form>
               <?php

               if(isset($_POST['submit'])){

                $nama =addslashes(ucwords($_POST['nama']));
                $user =addslashes($_POST['username']);
                $level =$_POST['level'];
                $pass ='123456';

                $cek = mysqli_query($conn, "SELECT username FROM pengguna WHERE username = '".$user."'");
                if(mysqli_num_rows($cek) > 0){
                    echo '<div class= "alert alert-error">User name sudah di pakai</div>';
                }
                else
                {

                    $simpan= mysqli_query($conn,"INSERT INTO pengguna VALUES (
                null,
                '".$nama."',
                '".$user."',
                '".MD5($pass)."',
                '".$level."',
                null, 
                null
                )");

                if($simpan){
                    echo'<div class="alert alert-succes">data berhasil di simpan</div>';
                }else{
                    echo'Gagal menyimpan data'.mysqli_error($conn);
                }

                }

                
               }
               ?>
               </div>
          </div>

       </div>

    </div>
    <?php include'footer.php'?>