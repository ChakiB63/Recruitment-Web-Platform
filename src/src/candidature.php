<?php
require("config.php");
session_start();
$quete_exp="SELECT expe, a_exp FROM poste where poste_id='$_SESSION[poste]'";
$res_exp=$mysql->query($quete_exp);
while(NULL!==($row_exp=$res_exp->fetch_array())){
    if ($row_exp['expe']="OUI") {
        $n=0;
        foreach ($_REQUEST as $key => $value) {
            if (strchr($key,"debut")) {
                $n++;
            }
        }
        $i=0;
        $perso=0;
        require('date.php');
        for ($i=0; $i < $n; $i++) { 
            $d='debut_'.$i;
            $debut=$_REQUEST[$d];
            $f='fin_'.$i;
            $fin=$_REQUEST[$f];
            $perso+=compare($debut,$fin);
        }
        if ($perso<365*$row_exp['a_exp']) {
            echo "<div class=\"alert alert-danger alert dismissible\">
                    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                    <strong>VOTRE EXPERIENCE</strong> N'EST PAS SUFFISANTE POUR POSTULER A CET EMPLOI.
                </div>";
        session_write_close();
        require("offres.php");
        exit();
        }
}}

$quete_test="SELECT candidat_id, id_connexion FROM candidat where id_poste='$_SESSION[poste]'";
$res=$mysql->query($quete_test);
while (NULL!==($row=$res->fetch_array())) {
    //$_SESSION['candidat']=$row['candidat_id'];
    if ($row['id_connexion']==$_SESSION['connexion']) {
        echo "<div class=\"alert alert-warning alert dismissible\">
                <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong></strong>Vous n'avez le droit de postuler qu'une seule fois pour chaque poste.
            </div>";
        session_write_close();
        require("offres.php");
        exit();
    }
}
 if (/*$_FILES['img']['error'] || $_FILES['cv']['error'] || $_FILES['piece']['error'] || $_FILES['diplome']['error'] ||*/ $_FILES['docum']['error']) {
    echo "<div class=\"alert alert-warning alert dismissible\">
                <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong></strong>Veillez a ce que les fichiers sont completement telecharges.
            </div>";
    session_write_close();
    require("candidature_form.php");
    exit();
}
define('taille', 2000000);
if (/*$_FILES['img']['size']>taille || $_FILES['cv']['size']>taille || $_FILES['piece']['size']>taille || $_FILES['diplome']['size']>taille ||*/ $_FILES['docum']['size']>taille) {
    echo "<div class=\"alert alert-warning alert dismissible\">
                <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong></strong>Veillez a ne pas depasser la taille pour les fichiers telecharges.
            </div>";
    session_write_close();
    require("candidature_form.php");
    exit();
}
if(/*strtolower(substr(strrchr($_FILES['img']['name'],'.'),1))!='jpg' || 
strtolower(substr(strrchr($_FILES['cv']['name'],'.'),1))!='pdf' || strtolower(substr(strrchr($_FILES['piece']['name'],'.'),1))!='pdf' 
|| strtolower(substr(strrchr($_FILES['diplome']['name'],'.'),1))!='pdf' ||*/ strtolower(substr(strrchr($_FILES['docum']['name'],'.'),1))!='pdf')
{
    echo "<div class=\"alert alert-danger alert dismissible\">
                <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong></strong>Veillez a respecter les extensions des fichiers.
            </div>";
    session_write_close();
    require("candidature_form.php");
    exit();
}
/*
$_SESSION['connexion']=2;
$_SESSION['poste']=1;
 $quete1="SELECT id_connexion, id_poste FROM candidat";
$res1=$mysql->query($quete1);
$row1=$res1->fetch_array(); 
$namefile=$row1[0]+1;*/

//session_start();
$dir='C:\laragon\www\Php_projects\Appel_candidature\candidat\\'.$_SESSION['poste'];
if (!file_exists($dir)) {
    mkdir($dir, 0777, true);
}
if(/*move_uploaded_file($_FILES['img']['tmp_name'],$dir.'\\'.$_SESSION['connexion']."_img.jpg")
&& move_uploaded_file($_FILES['cv']['tmp_name'],$dir.'\\'.$_SESSION['connexion']."_cv.pdf")
&& move_uploaded_file($_FILES['piece']['tmp_name'],$dir.'\\'.$_SESSION['connexion']."_piece.pdf")
&& move_uploaded_file($_FILES['diplome']['tmp_name'],$dir.'\\'.$_SESSION['connexion']."_diplome.pdf")
&&*/ move_uploaded_file($_FILES['docum']['tmp_name'],$dir.'\\'.$_SESSION['connexion']."_docum.pdf"))
{
    $quete2="INSERT INTO candidat( id_poste, id_connexion, niveau, domaine, filiere, ecole) 
    VALUES ('$_SESSION[poste]','$_SESSION[connexion]','$_REQUEST[niveau]','$_REQUEST[domaine]',
    '$_REQUEST[filiere]','$_REQUEST[ecole]')";
    if($mysql->query($quete2))
    {
        /* $n=sizeof($_REQUEST['debut']);
        for ($i=0; $i < $n; $i++) { 
            $quete_exp="INSERT INTO experience(id_candidat, debut, fin) VALUES ('$_SESSION['candidat']',
           'date_format(date_create($_REQUEST['debut'][i]),"y-m-d)"', 'date_format(date_create($_REQUEST['fin'][i]),"y-m-d)')";
            if ($mysql->query($quete_exp)) {
                continue;
            }
            echo "<div class=\"alert alert-danger alert dismissible\">
            <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
            <strong></strong>Operation echouee, lors d'enregistrement d'experience.
            </div>";
        } */
        
        echo "<div class=\"alert alert-success alert dismissible\">
                <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong></strong>Operation reussie.
            </div>";
        $mysql->close();
        session_write_close();
        require("offres.php");
        exit();
    }
    else {
        $next=$_SESSION['connexion']."_docum.pdf";
        unlink($dir.'/'.$next);
        echo "<div class=\"alert alert-danger alert dismissible\">
                    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                    <strong></strong>Operation echouee.
                </div>";
        $mysql->close();
        session_write_close();
        require("offres.php");
        exit();
    }
}














/*
// Check if the form was submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Check if file was uploaded without errors
    if(isset($_FILES["anyfile"]) && $_FILES["anyfile"]["error"] == 0){
        $allowed = array{"jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png"};
        $filename = $_FILES["anyfile"]["name"];
        $filetype = $_FILES["anyfile"]["type"];
        $filesize = $_FILES["anyfile"]["size"];
     
        // Validate file extension
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if(!array_key_exists($ext, $allowed)) die("Error: Please select a valid file format.");
     
        // Validate file size - 10MB maximum
        $maxsize = 10 * 1024 * 1024;
        if($filesize > $maxsize) die("Error: File size is larger than the allowed limit.");
     
        // Validate type of the file
        if(in_array($filetype, $allowed)){
            // Check whether file exists before uploading it
            if(file_exists("upload/" . $filename)){
                echo $filename . " is already exists.";
            } else{
                if(move_uploaded_file($_FILES["anyfile"]["tmp_name"], "upload/" . $filename)){
 
                    $sql="INSERT INTO images(file,type,size) VALUES('$filename','$filetype','$filesize')";
                     
                    mysqli_query($conn,$sql);
 
                    echo "Your file was uploaded successfully.";
                }else{
 
                   echo "File is not uploaded";
                }
                 
            } 
        } else{
            echo "Error: There was a problem uploading your file. Please try again."; 
        }
    } else{
        echo "Error: " . $_FILES["anyfile"]["error"];
    }
}
*/

?>