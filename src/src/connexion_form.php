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

        
    <div class="container-fluid text-center bg-2" style="height: 6em;">
                    <div class="row" >
                    <h2><a href="http://www.onp.ma/"><img id="logo" src="logo.png" alt="logo onp"  style=" float: left;"></a>
                   AU SERVICE DU DEVELOPPEMENT DE LA FILIERE PECHE DEPUIS 1969</h2>
                </div>
            </div>
        
        
        <div class="container" >
        <h2 style="text-align:center" class="title">Bienvenu(e) a la plateforme de candidature pour emploi chez ONP</h2>
        <br><br>
        <?php
        session_start();
        session_unset();
        session_destroy();
        ?>
        <form class="form-horizontal" method="post" action="connexion.php" >
            <div class="form-group">
                <label class="control-label col-md-2" for="email">E-MAIL:</label>
            
                <div class="col-md-6">
                    <input class="form-control" type="email" name="email" id="email" required>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-2" for="mdp">MOT DE PASSE:</label>
            
                <div class="col-md-6">
                    <input class="form-control" type="password" name="mdp" id="mdp" >
                </div>
            </div>
            <div class="form-group">
            <div class="col-offset-sm-3 col-sm-3">
            <button  type="submit"  class="btn btn-success">SE CONNECTER</button></div></div>

          


        <!--Autre mise-en-page............
        <table>
        <tr class="contenant">
            <td id="donnee"><label for="email">E-MAIL:</label></td>
            <td id="reponse"><input type="email" name="email" id="email" ></td>
        </tr>
        <tr class="contenant">
            <td id="donnee"><label for="mdp">MOT DE PASSE:</label></td>
            <td id="reponse"><input type="password" name="mdp" id="mdp" ></td>
        </tr>
        <tr>
        <td><input type="submit" value="SE CONNECTER"></td>

        </tr>  
        </table>-->
        </form>
        <h3>Vous n'etes pas inscrit(e)? Creer votre compte<a href="inscription_form.php"> ici</a>.</h3>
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
                <form class="form" method="post" action="mailto:cchhaakkiibb63@gmail.com">
                    <textarea cols="40" rows="2" placeholder="Votre message"></textarea><br>
                    <input type="email" placeholder="Votre e-mail" required>
                    <input class="btn btn-primary" type="submit" value="Envoyer">
                </form>
            </div>
            </div>
        </div>
        <footer><div class="container-fluid text-center bg-3">2015 - ONP. Tous droits sont réservés.</div> 
        </footer>
    </body>


