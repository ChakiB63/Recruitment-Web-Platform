<?php
require("config.php");
//session_start();
$dir='C:\laragon\www\Php_projects\Appel_candidature\candidat\\'.$_SESSION['poste'];
if (isset($_REQUEST['enregistrer'])) {
    foreach ($_REQUEST as $key => $value) {
        if (strchr($key,"observation")!=NULL) {
            $id=substr(strchr($key,"_"),1);
            $quete5="UPDATE candidat SET observation='$value' WHERE candidat_id='$id'";
            $mysql->query($quete5);
        }
    }
    require('admin_candidats.php');
    exit();
    
}
if (isset($_REQUEST['suppression']))
{
    $quete1="DELETE FROM poste where poste_id='$_SESSION[poste]'";
    $quete2="DELETE FROM candidat where id_poste='$_SESSION[poste]'";
    $quete3="DELETE FROM domaine where id_poste='$_SESSION[poste]'";
    $quete4="DELETE FROM niveau where id_poste='$_SESSION[poste]'";
    if($mysql->query($quete1) && $mysql->query($quete3))
    {
        
        if ($mysql->query($quete2) && $mysql->query($quete4)) {
            $mysql->close();
        require("admin_delete.php");
        delete($dir);
        session_write_close();
        require("admin_offres.php");
        }
    }
    else {
        echo "<div class=\"alert alert-danger alert dismissible\">
                <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong></strong>VEUILLEZ REESSAYER L'OPERATION,SVP.
            </div>";
        $mysql->close();
        session_write_close();
        require("admin_candidats.php");

    }
    
    exit();
}
if (isset($_REQUEST['envoi']))
{
    $subject="Reponse pour votre demande de travail.";
    $mess1="Bonjour,\nNous vous felicitons pour avoir ete accepte chez nous. \nVous receverez la suite de la procedure d'inscription,
    prochainement dans un courriel electronque.\n A BIENTOT.";
    $mess2="Bonjour,\nNous avons le regret de vous informer que votre demande a ete rejetee. \nLes caracteristiques que nous cherchons
    ne sont pas compatibles avec les tiennes, ainsi nous etions obliges a refuser votre dossier.\n
    Bonne chance dans vos prochaines tentatives.";
    foreach($_REQUEST as $key=>$value)
    {
        if ($value=="oui" || $value=="non") {
            $quete6="SELECT email From connexion o JOIN candidat a ON o.connexion_id=a.candidat_id 
            where candidat_id='$key'";
            $res=$mysql->query($quete6);
            while(NULL!==($row=$res->fetch_array()))
            {
                if ($value=="oui")
                {
                    mail($row['email'],$subject,$mess1);
                }
                elseif ($value=="non") {
                    mail($row['email'],$subject,$mess2);
                }
            }
            echo "<div class=\"alert alert-success alert dismissible\">
                    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                    <strong></strong>LES E-MAILS ONT ETE ENVOYES.
                </div>";
        }
    }
    session_write_close();
    require("admin_candidats.php");
    exit();
}
?>