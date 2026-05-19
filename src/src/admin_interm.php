 <?php
foreach ($_REQUEST as $key => $value) {
    if ($value=="LISTE DES CANDIDATS") {
        session_start();
        $_SESSION['poste']=$key;
        session_write_close();
        require('admin_candidats.php');
    }
}
 ?>