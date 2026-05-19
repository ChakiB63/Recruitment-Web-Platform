<!doctype html>
<html>
    <head>
        <title>Plateforme de candidature pour emploi chez ONP</title>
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
/*
$quete1="SELECT nom, prenom FROM `connexion` WHERE connexion_id='$_SESSION[connexion]'";
$res1=$mysql->query($quete1);
while (NULL !== ($row1 = $res1->fetch_array())) {
    echo "<h3>Bienvenue ".$row1['nom']." ".$row1['prenom']."</h3>";
    }
*/

require("config.php");
echo "<h2>BIENVENUE A LA PLATEFORME DE RECRUTEMENT CHEZ L'ONP.<h2>";
echo "<h4>Pour la liste de toutes les personnes qui se sont connectees a la plateforme, cliquez <a href=\"admin_liste_compte.php\">ici</a>.</h4>";
echo "<h4>Pour ajouter une offre de travail, cliquez <a href=\"admin_ajout_form.php\">ici</a>.</h4>";
$quete2="SELECT * FROM `poste`";
$res2=$mysql->query($quete2);
echo "<form class=\"form\" method=\"post\" action=\"admin_interm.php\">";

echo "<table class=\"table table-striped\"><tr><th>REFERENCE</th><th>POSTE</th><th>AGE MAXIMAL</th><th>EXPERIENCE</th><th>ANNEE D'EXPERIENCE EXIGEE</th><th>INFOS SUPPLEMENTAIRE</th><th>LISTES DES CANDIDATS</th></tr>";


while (NULL !== ($row2 = $res2->fetch_array())) {
    $dir="..\candidat\\".$row2['poste_id'];
    echo "<tr><td>".$row2['reference']."</td><td>".$row2['poste']."</td><td>".$row2['a_max'].
    "</td><td>".$row2['expe']."</td><td>".$row2['a_exp']."</td><td><a target=\"_blank\" 
    href=".$dir."\info.pdf>INFOS SUPPLEMENTAIRES</a></td>";
    echo "<td><div class=\"form-group\">
    <div class=\"col-sm-10\">
    <input type=\"submit\" class=\"btn btn-success\" value=\"LISTE DES CANDIDATS\" name=\"".$row2['poste_id']."\"></td></tr>";
    /* echo "<div class='\"'contenant\"><div class=\"titre\">".$row2['poste_id'].")- ".$row2['titre'].":</div><br>
    <div class=\"tache\">".$row2['taches']."</div><br><div class=\"exp\">Experience exigee: .".$row2['exp']."</div><br>
    <input type=\"submit\" class=\"btn btn-success\" value=\"CANDIDATS\" name=\"".$row2['poste_id']."\"></div> <br><br><br>"; */
}
$mysql->close();
echo "</table></form>";
echo "<br><br><br><a href=\"connexion_form.php\"><button class=\"btn btn-warning\">DECONNEXION</button></a>";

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