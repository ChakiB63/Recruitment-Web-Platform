<!doctype html>
<html>
    <head>
        <title>Liste des candidats pour emploi chez ONP</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

        <link rel="stylesheet" href="test.css"> 
    </head>
    <body class="">

        <header>
        <div class="container-fluid text-center bg-2" style="height: 6em;">
                    <div class="row" >
                    <h2><img id="logo" src="logo.png" alt="logo onp" style=" float: left;">
                   AU SERVICE DU DEVELOPPEMENT DE LA FILIERE PECHE DEPUIS 1969</h2>
                </div>
            </div>
        </header>
        <br>

        <div class="container" >

<?php 

echo "<table class=\"table table-striped\"><caption>LISTE DES CANDIDATS</caption>";

require("config.php");
//session_start();
$quete="SELECT connexion_id,candidat_id,nom,prenom,niveau,domaine,ecole,filiere,observation FROM connexion o
 JOIN candidat a on a.id_connexion=o.connexion_id where id_poste='$_SESSION[poste]'; ";
$res=$mysql->query($quete);
echo "<tr><th>NOM</th><th>PRENOM</th><th>NIVEAU</th><th>DOMAINE</th>
<th>ETABLISSEMENT</th><th>FILIERE</th><th>DOCUMENTS JOINTS</th><th>OBSERVATIONS</th>
<th>ADMISSIBILITE</th></tr>";


$namefile=$_SESSION['poste']."\\";
$dir='..\candidat\\';
$dir.=$namefile;
echo "<form method=\"POST\" ACTION=\"admin_envoi.php\">";
while (NULL !== ($row = $res->fetch_array())) {
    echo "<tr><td>".$row['nom']."</td><td>".$row['prenom']."</td><td>".$row['niveau']."</td><td>".
    $row['domaine']."</td><td>".$row['ecole']."</td><td>".$row['filiere']."</td>
    <td><a target=\"_blank\" href=".$dir.$row['connexion_id']."_docum.pdf>Documents joints</a>
    </td><td><input type=\"text\" name=\"observation_".$row['candidat_id']."\" value=\"".$row['observation'].
    "\"/></td>";

echo "<td><input type=\"radio\" name=".$row['candidat_id']." value=\"oui\">OUI
<input type=\"radio\" name=".$row['candidat_id']." value=\"non\">NON</td></tr>";

}
echo "</table>";
echo "<br><br><input type=\"submit\" name=\"enregistrer\" class=\"btn btn-primary\" value=\"ENREGISTRER LES OBSERVATIONS\">";
echo "<br><br><input type=\"submit\" name=\"envoi\" class=\"btn btn-success\" value=\"ENVOYER LES REPONSES\"><br><br>";
echo "<input type=\"submit\" name=\"suppression\" class=\"btn btn-danger\" value=\"SUPPRIMER CETTE OFFRE ET SES DOSSIERS DE CANDIDATURE.\">";
$mysql->close();
session_write_close();
echo "</form>";
echo "<br><br><a href=\"admin_offres.php\"><button type=\"button\" class=\"btn btn-default\">RETOUR VERS LES OFFRES</button></a>";


?>
        </div>
        <div class="container-fluid bg-2">
            <div class="row">
            <div class="col-md-6 container">
                <ul>LIENS UTILES</ul>
                <li><a href="#">Ministere de l'Agriculture, de la Peche Maritime, du Developpement Rural et des Eaux et Forets
                </a></li>
                <li><a href="#">Salon Halieutis
                </a></li>
                <li><a href="#">Hout Bladi
                </a></li>
                <li><a href="#">Agence Nationale pour le Developpement de l'Aquaculture
                </a></li>
                <li><a href="#">Institut National de Recherche Halieutique
                </a></li>
                <li><a href="#">Office National de Securite Sanitaire des Produits Alimentaires
                </a></li>
                <li><a href="#">Etablissement Autonome de Controle et de Coordination des Exportations</a></li>
            </div>
            <div class="col-md-6 container">
                <h3>CONTACTEZ-NOUS</h3>
                <form method="post" action="mailto:cchhaakkiibb63@gmail.com">
                    <textarea cols="40" rows="2" placeholder="Votre message"></textarea><br>
                    <input type="email" placeholder="Votre e-mail" required>
                    <input type="submit" class="btn btn-primary" value="Envoyer">
                </form>
            </div>
            </div>
        </div>
        <footer><div class="container-fluid text-center bg-3">2015 - ONP. Tous droits sont réservés.</div> 
        </footer>
    </body>
