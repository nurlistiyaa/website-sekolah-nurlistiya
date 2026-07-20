<?php include'header.php'?>

<?php 
date_default_timezone_set("Asia/Jakarta");
$pengguna = mysqli_query($conn,"SELECT * FROM pengguna WHERE id= '".$_GET['id']."'");


if(mysqli_num_rows($pengguna) == 0) {
    echo "<script>window.location='pengguna.php'</script>";

}
$p = mysqli_fetch_object($pengguna);

?>

    <div class="content">

        <div class="container">
        
            <div class="box">
    
               <div class="box-header">
              Pengguna
               </div>
               <div class="box-body">

               EDIT PENGGUNA
               <form action="" method="POST">

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama" placeholder="masukan nama anda" class="input-control" value= "<?= $p-> nama?>" required>
</div>

<div class="form-group">

<label>Usename</label>

<input type="text" name="username" placeholder="masukan nama anda" class="input-control" value= "<?= $p-> username?>" required>
</div>

<div class="form-group">

<label>Level</label>
<select name="level" class="input-control" required>
    <option value="">Pilih</option>
    <option value="Super Admin" <?= ($p ->level == 'Super Admin')? 'selected':''?>>Super admin</option>
    <option value="Admin" <?= ($p ->level == 'Admin')? 'selected':''?>>Admin Biasa</option>
   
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
                $currdate = date('Y-m-d H:i:s');
               
$update = mysqli_query($conn, "UPDATE pengguna SET
nama = '".$nama."',
username = '".$user."',
level = '".$level."',
updated_at = '".$currdate."'
WHERE  id = '".$_GET['id']."'
");
                

                if($update){
                    echo "<script>window.location='pengguna.php?success=Edit Data Berhasil'</script>";
                }else{
                    echo'Gagal mengedit data'.mysqli_error($conn);
                }
               }
               ?>
               </div>
          </div>

       </div>

    </div>
    <?php include'footer.php'?> 