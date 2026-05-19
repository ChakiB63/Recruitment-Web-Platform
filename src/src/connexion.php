<?php


    require("config.php");

    $email=$_REQUEST['email'];
    $mdp=$_REQUEST['mdp'];

    $quete="SELECT email, mdp, connexion_id FROM `connexion`";
    $res=$mysql->query($quete);
    while (NULL !== ($row = $res->fetch_array()))
    {
        if ($email==$row['email'] && $row['mdp']==$mdp) {  
            if ($row['connexion_id']==1) {
                require("admin_offres.php");
                exit();
            }
            else {
                session_start();
                $_SESSION['connexion']=$row['connexion_id'];
                session_write_close();
                $mysql->close();
                require("offres.php");
                exit();
            }
            
        }
    }
    
    echo "<div class=\"alert alert-danger alert dismissible\">
    <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong>VOS DONNEES SONT ERRONEES.</strong> Veuillez s'assurer de vos coordonnees avant de les rentrer encore une fois.
            </div>";
    require("connexion_form.php");
    $mysql->close();    

?>
   