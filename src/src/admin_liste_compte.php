<!doctype html>
<html>
    <head>
        <title>Liste des personnes inscrites</title>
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

    <table class="table table-striped">
    <caption >LISTE DES PERSONNES INSCRITES</caption>
    <?php
    require("config.php");
    
    $quete="SELECT * FROM `connexion` ORDER BY connexion_id ";

    $res=$mysql->query($quete);
    echo "<tr><th>CIN</th><th>NOM</th><th>PRENOM</th><th>E-MAIL</th><th>DATE DE NAISSANCE</th><th>LIEU DE NAISSANCE</th></tr>";


    while (NULL !== ($row = $res->fetch_array())) {
        if ($row['connexion_id']!=1) {
            echo "<tr><td>".$row['cin']."</td><td>".$row['nom']."</td><td>".$row['prenom']."</td><td>".$row['email']."</td><td>".$row['date_naissance']."</td><td>".$row['lieu_naissance']."</td></tr>";

        }

    }
    $mysql->close();
    ?>
    </table>
    <a href="admin_offres.php"><button class="btn btn-default">RETOUR VERS LES OFFRES</button></a>
    <!--<form method="post" action="">
        <br/><br/><br/><input type="submit" value="" name="retour">
    </form>-->
    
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
