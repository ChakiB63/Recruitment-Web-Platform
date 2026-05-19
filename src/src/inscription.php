<?php

require("config.php");

$cin=$_POST['cin'];
$mdp=md5($cin);
$email=$_POST['email'];
$nom=$_POST['nom'];
$prenom=$_POST['prenom'];
//$date=date('y-m-d',strtotime($_POST['date']));
$date=date_format(date_create($_POST['date']),"y-m-d");
$lieu=$_POST['lieu'];

$quete2="SELECT cin FROM connexion";
$res=$mysql->query($quete2);
while (NULL!=($row=$res->fetch_array())) {
    if ($cin==$row['cin'])
    {
        echo "<div class=\"alert alert-warning alert dismissible\">
    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong>Attention!</strong> LA PERSONNE QUI PORTE CE NUMERO DE CIN EST DEJA INSCRITE DANS LA PLATEFORME ONP.
            </div>";
        require("connexion_form.php");
        exit();
    }
}

$quete="INSERT INTO connexion(cin,email,nom,prenom,date_naissance,lieu_naissance,mdp) 
        VALUES ('$cin','$email','$nom','$prenom','$date','$lieu','$mdp');";
if($mysql->query($quete))
{
    $subject="Accuse d'inscription et mot de passe d'acces a votre compte";
    $message=$nom." ".$prenom.",\nvous avez ete inscrit avec succes dans la plateforme pour candidature chez ONP.\nVos coordonnees pour connexion sur la plateforme seront:
        \n\tAdresse electronique: ".$email."\n\tMot De Passe: ".$mdp. "\n\n\nBonne chance.";
    mail($email,$subject, $message);
    echo "<div class=\"alert alert-success alert dismissible\">
    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong>Votre inscription a reussi</strong>, vous receverez le mot de passe dans votre boite electronique.
            </div>";
    require('connexion_form.php');
}
else {
    echo "<div class=\"alert alert-danger alert dismissible\">
                <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong></strong>Desole, mais votre inscription n'a pas reussi, veuillez reessayer s'il vous plait.<br>Et essayez d'eviter les caracteres speciaux.
            </div>";
    require('inscription_form.php');
}
$mysql->close();


?>
