
<?php

/* if (isset($_REQUEST['annuler'])) {
    require("admin_offres.php");
    exit();
} */


require("config.php");
$date1=date_format(date_create($_REQUEST['date_debut']),"y-m-d");
$date2=date_format(date_create($_REQUEST['date_fin']),"y-m-d");

$quete="INSERT INTO `poste`(`reference`, `poste`, `expe`, `a_exp`, `a_max`, `date_debut`, `date_fin`) 
VALUES ('$_REQUEST[reference]','$_REQUEST[poste]', '$_REQUEST[expe]','$_REQUEST[a_exp]','$_REQUEST[a_max]',
'$date1','$date2')";
$quete2="SELECT MAX(poste_id) FROM poste";
if ($mysql->query($quete)) {

    $res=$mysql->query($quete2);
    while (NULL!==($row=$res->fetch_array())) {
        $dir='C:\laragon\www\Php_projects\Appel_candidature\candidat\\'.$row[0].'\\';
        $id=$row[0];
    }
    foreach ($_REQUEST['niveau'] as $key=>$value) {
        $quete3="INSERT INTO `niveau`(`id_poste`, `niveau`) VALUES ('$id', '$value')";
        if (! $mysql->query($quete3)) {
            echo "<div class=\"alert alert-warning alert dismissible\">
                        <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                        <strong>ERREUR!</strong>Le niveau n'a pas pu etre ajoute.
                    </div>";
            require("admin_ajout_form.php");
            exit();
        }
    }
    foreach ($_REQUEST['domaine'] as $value) {
        $quete4="INSERT INTO `domaine`(`id_poste`, `domaine`) VALUES ('$id', '$value')";
        if (! $mysql->query($quete4)) {
            echo "<div class=\"alert alert-warning alert dismissible\">
                        <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                        <strong>ERREUR!</strong>Le domaine n'a pas pu etre ajoute.
                    </div>";
            require("admin_ajout_form.php");
            exit();
        }
    }
    
    if ( $_FILES["info"]['error']) {
        echo "<div class=\"alert alert-warning alert dismissible\">
                    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                    <strong></strong>Veillez a ce que le fichier soit completement telecharge.
                </div>";
        session_write_close();
        require("admin_ajout_form.php");
        exit();
    }
    define('taille', 2000000);
    if ( $_FILES["info"]['size']>taille) {
        echo "<div class=\"alert alert-warning alert dismissible\">
                    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                    <strong></strong>Veillez a ne pas depasser la taille pour le fichier telecharge.
                </div>";
        session_write_close();
        require("admin_ajout_form.php");
        exit();
    }
    if(strtolower(substr(strrchr($_FILES['info']['name'],'.'),1))!='pdf')
    {
        echo "<div class=\"alert alert-danger alert dismissible\">
                    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                    <strong></strong>Veillez a respecter l'extension du fichier.
                </div>";
        session_write_close();
        require("admin_ajout_form.php");
        exit();
    }
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
    $dir.="info.pdf";
    if( move_uploaded_file($_FILES['info']['tmp_name'], $dir))
    { 
    echo "<div class=\"alert alert-success alert dismissible\">
    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
    <strong></strong>Operation reussie.
    </div>";
    $mysql->close();
    require("admin_offres.php");}
}
else {
    echo "<div class=\"alert alert-danger alert dismissible\">
                    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                    <strong>ERREUR! </strong>Le poste n'a pas ete ajoute.
                </div>";
        session_write_close();
        require("admin_ajout_form.php");
}
?>





