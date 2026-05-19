<!doctype html>
<html>
    <head>
        <title>Candidature pour emploi chez ONP</title>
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
        <h1>Formulaire d'ajout de poste:</h1>
        <form class="form-horizontal" method="post" action="admin_ajout.php" enctype="multipart/form-data" target="_self" >  
            <!-- <h4>Veillez a preceder les apostophes lors du remplissage des informations
             par <br>le caractere antislash "\" et pour saut de la ligne veuillez taper: &ltbr/&gt. 
             <br>Sinon, votre demande ne sera pas prise en charge.</h4> -->
             <div class="form-group">
             <label class="control-label col-md-2" for="reference">REFERENCE</label>
             <div class="col-md-10">
            <input class="form-control" type="text" id="reference" name="reference" required></div></div>
             <div class="form-group">
             <label class="control-label col-md-2" for="poste">POSTE</label>
             <div class="col-md-10">
            <input class="form-control" type="text" id="poste" name="poste" required></div></div>
            <div class="form-group">
            <label class="control-label col-md-2">DOMAINE</label>
            <input type="checkbox" name="domaine[]" value="DEVELOPPEMENT WEB" id="dev"> <label for="dev">DEVELOPPEMENT WEB</label>
            <input type="checkbox" name="domaine[]" value="RESEAUX INFORMATIQUES" id="res"> <label for="res">RESEAUX INFORMATIQUES</label>
            <input type="checkbox" name="domaine[]" value="DATA SCIENCE" id="data"> <label for="data">DATA SCIENCE</label>
            <input type="checkbox" name="domaine[]" value="COMPTABILITE" id="compt"> <label for="compt">COMPTABILITE</label>
            <input type="checkbox" name="domaine[]" value="MANAGEMENT & MARKETING" id="mana"> <label for="mana">MANAGEMENT & MARKETING</label>
        </div>
            <div class="form-group">
            <label class="control-label col-md-2">NIVEAU</label>
            <input type="checkbox" name="niveau[]" value="BTS" id="bts"> <label for="bts">BTS</label>
            <input type="checkbox" name="niveau[]" value="DUT" id="dut"> <label for="dut">DUT</label>
            <input type="checkbox" name="niveau[]" value="DEUG" id="deug"> <label for="deug">DEUG</label>
            <input type="checkbox" name="niveau[]" value="LICENCE" id="licence"> <label for="licence">LICENCE</label>
            <input type="checkbox" name="niveau[]" value="MASTER" id="master"> <label for="master">MASTER</label>
            </div>
            <div class="form-group">
            <label class="control-label col-md-2" for="expe">EXPERIENCE EXIGEE</label>
            <div class="col-md-10">
            <select class="form-control" id="expe" name="expe">
                <option value="OUI">OUI</option>
                <option value="NON">NON</option>
            </select></div></div>
            <div class="form-group">
            <label class="control-label col-md-2"  for="a_exp">SI OUI, NOMBRE D'ANNEES D'EXPERIENCE EXIGEE</label>
            <div class="col-md-10">
            <input class="form-control" type="number" value="0" id="a_exp" name="a_exp" ></div></div>
            <div class="form-group">
            <label class="control-label col-md-2" for="a_max">AGE MAXIMAL DU RECRUTE</label>
            <div class="col-md-10">
            <input class="form-control" type="number" placeholder="MAXIMAL" max="40" id="a_max" name="a_max" required></div></div>
            <div class="form-group">
            <label class="control-label col-md-2" for="date">DISPONIBILITE DE L'OFFRE</label>
            <div class="col-md-5">
            <input class="form-control" type="date" placeholder="DEBUT" id="date" name="date_debut" required></div>
            <div class="col-md-5">
            <input class="form-control" type="date" placeholder="FIN" name="date_fin" required></div></div>
            <div class="form-group">
            <label class="control-label col-md-2" for="info"> INFOS SUR OFFRE: </label>
            <div class="col-md-10">
            <input class="form-control" type="file" id="info" name="info" required></div></div>
            <div class="form-group">
            <div class="col-offset-2 col-sm-10">
            <button  type="submit"  class="btn btn-success">AJOUTER</button></div></div>
            <div class="form-group">
            <div class="col-offset-2 col-sm-10">
            </form>

            <a href="admin_offres.php"><button class="btn btn-default" type="button">ANNULER</button></a></div></div>
            <!-- <input type="submit" value="AJOUTER" name="enregistrer">
            <input type="reset" value="EFFACER TOUT" name="effacer">
            <input type="submit" value="ANNULER" name="annuler"> -->
        
    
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