<!doctype html>
<html>
<?php
    require("config.php");
    foreach ($_REQUEST as $key => $value) {
        if ($value=="POSTULER") {
            session_start();
            $_SESSION['poste']=$key;
            session_write_close();}}
    
    //session_start(); 
    $quete1="SELECT * FROM `connexion` WHERE connexion_id='$_SESSION[connexion]'";
    $res1=$mysql->query($quete1);
    $row1 = $res1->fetch_array();
    
    $quete2="SELECT poste, reference, a_max, expe FROM `poste` WHERE poste_id='$_SESSION[poste]'";
    $res2=$mysql->query($quete2);
    $row2 = $res2->fetch_array();

    $quete3="SELECT niveau FROM `niveau` WHERE id_poste='$_SESSION[poste]'";
    $res3=$mysql->query($quete3);

    $quete4="SELECT domaine FROM `domaine` WHERE id_poste='$_SESSION[poste]'";
    $res4=$mysql->query($quete4);
    function verifi2()
    {
        global $row1, $row2;
        $entre=date_create($row1['date_naissance']);
        $sorti=date_create();
        $diff=date_diff($entre,$sorti)->format("%R%a ");
        $dif=(integer)$diff;
        if ($dif>365*$row2['a_max'] ) 
        {
            echo "<div class=\"alert alert-danger alert dismissible\">
            <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
            <strong></strong>VOTRE AGE NE CORRESPOND PAS A LA CATEGORIE D'AGE DEMANDEE POUR CETTE OFFRE.
            </div>";
            require("offres.php");
            exit();
        }
    }
    verifi2();
    
?>
    <head>
        <title>Depot de dossier de candidature pour emploi chez ONP</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
        <link rel="stylesheet" href="test.css"> 
        <script src="ajout.js"></script>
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
        echo "<h2 style=\"text-align:center\" class=\"title\">CANDIDATURE POUR LE POSTE: <em>".$row2['poste']."</em>, DE REFERENCE <mark>".$row2['reference']."</mark>:</h4>";
        ?>
        <br><br>
        <form class="form-horizontal" method="post" action="candidature.php" target="_self" enctype="multipart/form-data">
        <h3>Formulaire de depot:</h3><br>
            <!-- <p>NOM: <?php echo $row1['nom']; ?></p>
            <p>PRENOM: <?php echo $row1['prenom']; ?></p>
            <p>CIN: <?php echo $row1['cin']; ?></p>
            <p>DATE DE NAISSANCE: <?php echo $row1['date_naissance']; ?></p>
            <p>LIEU DE NAISSANCE: <?php echo $row1['lieu_naissance']; ?></p>
            <p>E-MAIL: <?php echo $row1['email']; ?></p>  -->
            <div class="form-group">
            <label class="control-label col-sm-2" for="nom">NOM:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="nom" name="nom" value="<?php echo $row1['nom']; ?>" disabled></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="prenom">PRENOM:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="prenom" name="prenom" value="<?php echo $row1['prenom']; ?>" disabled></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="lieu">LIEU DE NAISSANCE:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="lieu" name="lieu" value="<?php echo $row1['lieu_naissance']; ?>" disabled></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="date">DATE DE NAISSANCE:</label>
            <div class="col-sm-10">
            <input class="form-control" type="date" id="date" name="date" value="<?php echo $row1['date_naissance']; ?>" disabled></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="cin">CIN:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="cin" name="cin" value="<?php echo $row1['cin']; ?>" disabled></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="email">E-MAIL:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="email" name="email" value="<?php echo $row1['email']; ?>" disabled></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="niveau">NIVEAU D'ETUDES:</label>
            <div class="col-sm-10">
            <select name="niveau" class="col-sm-4"><?php
            while (NULL!==($row3 = $res3->fetch_array())) {
                echo "<option value=\"".$row3['niveau']."\">".$row3['niveau']."</option>";
            }?>
            </select></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="domaine">DOMAINE D'ETUDES:</label>
            <div class="col-sm-10">
            <select name="domaine" class="col-sm-4"><?php
            while (NULL!==($row4 = $res4->fetch_array())) {?>
            <option value='<?php echo $row4['domaine'];?>'><?php echo $row4['domaine'];?></option>
            <?php }?>
            </select></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="ecole">NOM D'ETABLISSEMENT:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="ecole" name="ecole" required></div></div>
            <div class="form-group">
            <label class="control-label col-sm-2" for="filiere">FILIERE:</label>
            <div class="col-sm-10">
            <input class="form-control" type="text" id="filiere" name="filiere" required></div></div>
            <?php if ($row2['expe']=="OUI") {  
            $i=0;          
            echo "<div class=\"form-group\">
            <label class=\"control-label col-sm-2\">EXPERIENCES PERSONNELLES: </label>
            <label class=\"control-label col-sm-2\" for=\"debut_".$i."\">DE: </label>
            <div class=\"col-sm-2\">
            <input class=\"form-control\" type=\"date\" id=\"debut_\" name=\"debut_".$i."\" required></div>
            <label class=\"control-label col-sm-2\" for=\"fin_".$i."\">JUSQU'A: </label>
            <div class=\"col-sm-2\">
            <input class=\"form-control\" type=\"date\" id=\"fin_".$i."\" name=\"fin_".$i."\" required></div>
            <button onclick=\"ajout();\" type=\"button\" class=\"btn btn-primary\">Ajouter</button>
            </div>";
            }?>
            <div class="form-group">
            <label class="control-label col-md-2" for="motiv">DOCUMENTS SCANNES: </label>
            <div class="col-md-10">
            <input class="form-control" type="file" id="motiv" name="docum" required></div></div>
            <div class="col-offset-2 col-md-10">
            <div class="alert alert-muted">Fichier combinant CV, PIECED'IDENTITE, DIPLOME ET LETTRE DE MOTIVTION ET ATTESTATIONS D'EXPERIENCE.<br>(Veillez a ce que l'extention soit .pdf et que le fichier ne depasse pas 2 MO, SVP.)</div>
            <!-- <div class="form-group">
            <label for="img">IMAGE DU PROFIL (Veillez a ce que l'extention soit .jpg et que le fichier ne depasse pas 2 MO, SVP.)</label><br/>
            <input type="file" id="img" name="img" required></div></div>
            <div class="form-group">
            <label for="cv">CV (Veillez a ce que l'extention soit .pdf et que le fichier ne depasse pas 2 MO, SVP.)</label><br/>
            <input type="file" id="cv" name="cv" required></div></div>
            <div class="form-group">
            <label for="piece">PIECE D'IDENTITE (Veillez a ce que l'extention soit .pdf et que le fichier ne depasse pas 2 MO, SVP.)</label><br/>
            <input type="file" id="piece" name="piece" required></div></div>
            <div class="form-group">
            <label for="diplome">DIPLOME (Veillez a ce que l'extention soit .pdf et que le fichier ne depasse pas 2 MO, SVP.)</label><br/>
            <input type="file" id="diplome" name="diplome" required></div></div> -->
            
            <div class="form-group">
            <div class="col-offset-2 col-sm-10">
            <button  type="submit"  class="btn btn-success" name="submit">POSTULER</button></div></div>
        </form>

        <a href="offres.php"><button class="btn btn-default" type="button" >ANNULER</button></a></div></div>
            
        
        <?php 
        $mysql->close();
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
</html>