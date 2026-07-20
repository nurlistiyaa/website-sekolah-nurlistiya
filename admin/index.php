<?php include'header.php'?>
    <div class="content">

        <div class="container">
        
            <div class="box">
    
               <div class="box-header">
              Dashboard<kanan></kanan>
               </div>
               <div class="box-body">
                 <h3>Selamat Datang <?= $_SESSION['uname'] ?> di Panel Admin <?= $d->nama ?></h3>
               </div>
          </div>

       </div>

    </div>
    <?php include'footer.php'?>