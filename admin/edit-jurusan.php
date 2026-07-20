<?php include 'header.php'; ?>

<?php 
date_default_timezone_set("Asia/Jakarta");

$jurusan = mysqli_query($conn,"SELECT * FROM jurusan WHERE id= '".$_GET['id']."'");

if(mysqli_num_rows($jurusan) == 0) {
    echo "<script>window.location='jurusan.php'</script>";
}

$p = mysqli_fetch_object($jurusan);
?>

<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header">
                EDIT JURUSAN
            </div>

            <div class="box-body">

                <form action="" method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" placeholder="nama jurusan" value="<?= $p->nama ?>" class="input-control" required>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="input-control" placeholder="keterangan"><?= $p->keterangan ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Gambar</label><br>
                        <img src="../uploads/jurusan/<?= $p->gambar ?>" width="200px" class="image"><br><br>

                        <!-- hidden gambar lama -->
                        <input type="hidden" name="gambar2" value="<?= $p->gambar ?>">

                        <input type="file" name="gambar" class="input-control">
                    </div>

                    <button type="button" class="btn" onclick="window.location='jurusan.php'">Kembali</button>
                    <input type="submit" name="submit" value="Simpan" class="btn btn-magenta">

                </form>

<?php
if(isset($_POST['submit'])){

    $nama = addslashes(ucwords($_POST['nama']));
    $ket = addslashes($_POST['keterangan']);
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

        $rename = 'jurusan'.time().'.'.$formatfile;

        // hapus gambar lama jika ada
        if(file_exists("../uploads/jurusan/".$_POST['gambar2'])){
            unlink("../uploads/jurusan/".$_POST['gambar2']);
        }

        move_uploaded_file($tmpname, "../uploads/jurusan/".$rename);

         }

    } else {

        // jika tidak ganti gambar
        $rename = $_POST['gambar2'];
    }

    // ==============================
    // PERBAIKAN INTI DI SINI
    // ==============================

    $id = $_GET['id'];   // pastikan update sesuai ID

    $update = mysqli_query($conn, "UPDATE jurusan SET
        nama = '".$nama."',
        keterangan = '".$ket."',
        gambar = '".$rename."',
        updated_at = '".$currdate."'
        WHERE id = '".$id."'
    ");

    if($update){
        echo "<script>window.location='jurusan.php?success=Edit Data Berhasil'</script>";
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