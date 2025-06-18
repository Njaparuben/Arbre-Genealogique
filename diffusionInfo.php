<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="images/arbreGenealogique.jpg" />

    
</head>
<body class="container">
    <?php
        include "navbar.php";
    ?>
    <div class="container" style=" box-shadow: 1px 1px 3px 3px #d5d5d5;padding-top: 10px; margin-bottom:30px">

        <div class='alert alert-success' id=''>
            <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
            <span class='glyphicon glyphicon-ok'></span> <strong>Lorsque vous saisissez 
                un message et vous validez, tous les membres de votre famille qui sont actifs
            (c'est à dire ayant un numero de télèphone et encore en vie) recevront se message avec comme label le nom de votre famille.</strong> 
        </div>

        <div class="form-group">
            <label for="">Message à diffuser :</label>
            <textarea name=""  cols="30" rows="10" class="form-control" id = "messageDiffusion"></textarea>
        </div>

        <div id="alertDifusion"></div>

        <div style="float:right; padding-bottom:20px;">
            <button class="btn btn-danger" id="annulerDiffusion">Annuler</button>
            <button class="btn btn-primary" id="envoieMsgdiffusion">Envoyer</button>
        </div>
    </div>

    


    
</body>
</html>