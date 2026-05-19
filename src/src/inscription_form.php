<!-- <!doctype html>
<html>
    <head>
        <title>Inscription a la plateforme de candidature pour emploi chez ONP</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.1/dist/js/adminlte.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.1/dist/css/adminlte.min.css">
    </head>
    <body class="dark-mode">
        <div class="container">
        <h1>Formulaire d'inscription:</h1>
        <form method="post" action="inscription.php" target="_self" >  
            <label for="nom">NOM</label><br/>
            <input type="text" id="nom" name="nom" required><br/><br/>
            <label for="prenom">PRENOM</label><br/>
            <input type="text" id="prenom" name="prenom" required><br/><br/>
            <label for="lieu">LIEU</label><br/>
            <input type="text" id="lieu" name="lieu" required><br/><br/>
            <label for="date">DATE</label><br/>
            <input type="date" id="date" name="date" required><br/><br/>
            <label for="cin">CIN</label><br/>
            <input type="text" id="cin" name="cin" required><br/><br/>
            <label for="email">EMAIL</label><br/>
            <input type="text" id="email" name="email" required><br/><br/>   
            <input type="submit" value="Enregistrer" name="enregistrer">
            <input type="reset" value="EFFACER TOUT">
        </form>
        <h3>Deja inscrit(e)? Connectez-vous<a href="connexion_form.php"> ici</a>.</h3>
        </div>
    </body>
</html> -->
<!doctype html>
<html>
    <head>
        <title>Inscription a la plateforme de candidature pour emploi chez ONP</title>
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
           
        <h1 style="margin-top: 50px;">Formulaire d'inscription:</h1>
        <form class="form-horizontal" method="post" action="inscription.php" target="_self" >  
            <div class="form-group">
            <label class="control-label col-sm-2" for="nom">NOM:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="nom" name="nom" required></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="prenom">PRENOM:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="prenom" name="prenom" required></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="lieu">LIEU DE NAISSANCE:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="lieu" name="lieu" required></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="date">DATE DE NAISSANCE:</label>
            <div class="col-sm-10">
            <input class="form-control" type="date" id="date" name="date" required></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="cin">CIN:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="cin" name="cin" required></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="email">E-MAIL:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="email" name="email" required></div></div> 
            <div class="form-group">
            <div class="col-offset-sm-2 col-sm-10">
            <button  type="submit"  class="btn btn-success">Enregistrer</button></div></div>

        </form>
        <h3>Deja inscrit(e)? Connectez-vous<a href="connexion_form.php"> ici</a>.</h3>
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

<!---
*Categorie d'age: entre 25 et 35
*Formation: bac+3 au moins.
*Capacites: 
-Maitrise totale de l'un des langages BACK-END, a savoir Php, Django, Js... 
-Adaptabilite a l'environnement de travail, et au travail de groupe.
-Connaissance des bases de l'architecture de l'ordinateur, du reseautage.
_Niveau moyen ou mieux dans le francais et l'anglais. -->

</html>