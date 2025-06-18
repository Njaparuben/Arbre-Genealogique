<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="bootstrap/bootstrap/dist/css/bootstrap.min.css">
	
	<link rel="stylesheet" href="css/page.css">
	<script type="text/javascript" src="bootstrap/bootstrap/dist/jquery.js"></script>
	<script type="text/javascript" src="bootstrap/bootstrap/dist/js/bootstrap.min.js"></script>
    <link rel="shortcut icon" type="image/x-icon" href="images/arbreGenealogique.jpg" />

</head>
<body class="container" id="bodyAuthentification">

    
    <div class="container" id="portailAuthentification" style=" box-shadow: 1px 1px 3px 3px #d5d5d5;padding-top: 10px;">

        <div>
            <img src="images/LogoGenealogie.png"  style="width:250px; height:35px; margin-bottom:15px;" alt=""><p style="justify-content:left; color: black;"><strong>DE LA FAMILLE KUITAMWA</strong></p>
        </div>

        <div class="form-group">
            <label for="">Nom d'utilisateur :</label><span id="indiqueObligatoire">*</span>
            <input type="text" class="form-control" id="login" placeholder="Entrez votre nom d'utlisateur">
        </div>

        <div class="form-group">
            <label for="">Mot de passe :</label><span id="indiqueObligatoire">*</span>
            <input type="password" class="form-control" id = "password" placeholder="Saisissez votre mot de passe">
        </div>

        <div class="form-group">
            <input type="checkbox" value="admin" id="connectionAdministrateur"> <label for=""> Se connecter comme administrateur</label>

        </div>

        <div id="alertauth" ></div>

        <div style="float:right;">
            <button class="btn btn-danger">Annuler</button>
            <button class="btn btn-primary" id="btnAuthentification">Connecter </button>
            
        </div><br>

        <div style="font-size:small; bottom:0;">
            <i>Design by ruben NJAPA & cesar WAMALAM.</i>
        </div>

        
    </div>

    <script type="text/javascript" src="js/page.js"></script>





    


</body>
</html>