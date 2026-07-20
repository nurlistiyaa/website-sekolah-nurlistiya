<?php include'header.php'?>
    <div class="content">

        <div class="container">
        
            <div class="box">
    
               <div class="box-header">
              Informasi
               </div>
               <div class="box-body">

               Tambah informasi
               <form action="" method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Judul</label>
<input type="text" name="judul" placeholder="judul" class="input-control" required>
</div>
<div class="form-group">
<label>Keterangan</label>
     <textarea name="keterangan" class="input-control" placeholder="keterangan"></textarea>
</div>
<div class="form-group">
<label>Gambar</label>
    <input type="file" name="gambar" class="input-control" required>
</div>

<button type="button" class="btn" onclick="window.location='informasi.php'">Kembali</button>
<input type="submit" name="submit" value="simpan" class="btn btn-magenta" >
               </form>
               <?php

               if(isset($_POST['submit'])){

                 //print_r($_FILES['gambar']);
                $judul =addslashes(ucwords($_POST['judul']));
                $ket =addslashes($_POST['keterangan']);

                 $filename = $_FILES['gambar']['name'];
                 $tmpname = $_FILES['gambar']['tmp_name'];
                 $filesize = $_FILES['gambar']['size'];

                 $formatfile = pathinfo($filename, PATHINFO_EXTENSION);

                 $rename = 'informasi'.time().'.'.$formatfile;

                 $allowedtype = array ('png', 'jpg', 'jpeg', 'gif');

                 if(!in_array($formatfile, $allowedtype)) {
                    echo'<div class="alert alert-error">format file tidak di izin kan.</div>';

                 }elseif($filesize >1000000){
                      echo'<div class="alert alert-error">ukuran file tidak boleh lebih dari 1mb</div>';
                 }else{

                 }
                    move_uploaded_file($tmpname, "../uploads/informasi/".$rename);

                $simpan = mysqli_query($conn, "
                 INSERT INTO informasi (judul, keterangan, gambar, created_at, updated_at, created_by)
                VALUES (
                    '$judul',
                    '$ket',
                    '$rename',
                    NOW(),
                    NOW(),
                    '".$_SESSION['uid']."'
                )
            ");

                if($simpan){
                    echo'<div class="alert alert-succes">data berhasil di simpan</div>';
                }else{
                    echo'Gagal menyimpan data'.mysqli_error($conn);
                }

                 }
                
               
               ?>
               </div>
          </div>

       </div>

    </div>
    <?php include'footer.php'?>