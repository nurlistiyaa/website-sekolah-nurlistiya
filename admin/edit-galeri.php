<?php include 'header.php'; ?>

<?php 
date_default_timezone_set("Asia/Jakarta");

$galeri = mysqli_query($conn,"SELECT * FROM galeri WHERE id= '".$_GET['id']."'");

if(mysqli_num_rows($galeri) == 0) {
    echo "<script>window.location='galeri.php'</script>";
}

$p = mysqli_fetch_object($galeri);
?>

<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header">
                EDIT GALERI
            </div>

            <div class="box-body">

                <form action="" method="POST" enctype="multipart/form-data">

                

                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" placeholder="keterangan" value="<?= $p->keterangan ?>" class="input-control" required>
                    </div>

                    <div class="form-group">
                        <label>Gambar</label><br>
                        <img src="../uploads/galeri/<?= $p->foto ?>" width="100px" class="image"><br><br>

                        <!-- hidden gambar lama -->
                        <input type="hidden" name="gambar2" value="<?= $p->foto ?>">

                        <input type="file" name="gambar" class="input-control">
                    </div>

                    <button type="button" class="btn" onclick="window.location='galeri.php'">Kembali</button>
                    <input type="submit" name="submit" value="Simpan" class="btn btn-magenta">

                </form>

<?php
if(isset($_POST['submit'])){

    $ket = addslashes(ucwords($_POST['keterangan']));
    $currdate = date('Y-m-d H:i:s');

    // jika user upload gambar baru
    if($_FILES['gambar']['name'] != ''){

        $filename  = $_FILES['gambar']['name'];
        $tmpname   = $_FILES['gambar']['tmp_name'];
        $filesize  = $_FILES['gambar']['size'];

        $formatfile = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        $allowedtype = array('png', 'jpg', 'jpeg', 'gif');

          if(!in_array($formatfile, $allowedtype)) {
                    echo'<div class="alert alert-error">format file tidak di izin kan.</div>';
                     return false;
                 }elseif($filesize >1000000){
                      echo'<div class="alert alert-error">ukuran file tidak boleh lebih dari 1mb</div>';
                      return false;
                 }else{

        if(!in_array($formatfile, $allowedtype)){
            echo '<div class="alert alert-error">Format file tidak diizinkan</div>';
            return false;
        }

        $rename = 'galeri'.time().'.'.$formatfile;

        // hapus gambar lama jika ada
        if(file_exists("../uploads/galeri/".$_POST['gambar2'])){
            unlink("../uploads/galeri/".$_POST['gambar2']);
        }

        move_uploaded_file($tmpname, "../uploads/galeri/".$rename);

         }

    } else {

        // jika tidak ganti gambar
        $rename = $_POST['gambar2'];
    }

    
    $id = $_GET['id'];   

    $update = mysqli_query($conn, "UPDATE galeri SET
        
        keterangan = '".$ket."',
        foto = '".$rename."',
        updated_at = '".$currdate."'
        WHERE id = '".$id."'
    ");

    if($update){
        echo "<script>window.location='galeri.php?success=Edit Data Berhasil'</script>";
    }else{
        echo 'Gagal mengedit data : '.mysqli_error($conn);
    }
}
?>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?> perbaiki 