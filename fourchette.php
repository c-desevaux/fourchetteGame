<?php
    //Jeu de la fourchette

    session_start();
    $form="<form></form>";
    $msg="";

    if(!isset($_POST["diff"])){
        $form ="<p>Entre: </p>
        <form method='POST'>
                    <select name='diff'>
                        <option value=10>0 - 10</option>
                        <option value=100>0 - 100</option>
                        <option value=1000>0 - 1000</option>
                        <option value=10000>0 - 10000</option>
                    </select>
                    <button type='submit' class='btn btn-danger'>Jouer</button>
                </form>";

    }   
    if(!isset($_SESSION["nbr"]) && isset($_POST["diff"])){
        $_SESSION["nbr"]= rand(0, $_POST["diff"]);             //Generer un chiffre aléatoire
        $_SESSION["tentative"] = 1;
    }
        
    if(isset($_SESSION["nbr"])){
        $nbr = $_SESSION["nbr"];
        $tenta = $_SESSION["tentative"];
        
            $form = "<form method='POST' class='d-flex flex-column justify-content-center align-items-center'>
                        <input type='number' name='test' autofocus required>
                        <button type='submit' class='btn btn-danger mt-3'>Valider</button>
                    </form>";

        if(isset($_POST["test"])){  //Recuprer le chiffre proposé par l'utilisateur
            $test = $_POST["test"];
            //Le comparer avec le chiffre généré 
            if($test==$nbr){ //dire si c'est gagné plus ou moins
                $msg = "<p>Vous avez gagné en ".$tenta." essais !</p>"; 
                unset($_SESSION["nbr"]);
                unset($_SESSION["tentative"]);
                unset($_POST["test"]);

                //Afficher un bouton recommencer en fin de partie
                $form = "<form action=".$_SERVER["PHP_SELF"]."><button class='btn btn-danger' autofocus>Recommencer</button></form>";

            }else if($test>$nbr){ 
                $msg = "Plus petit que ".$test." !</p>";
                $_SESSION["tentative"]=$tenta+1;        //Incrementer le nombre de tentative
            }else{
                $msg = "Plus grand ".$test." !</p>";
                $_SESSION["tentative"]=$tenta+1;
            }
        }
    } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css"/>
    <title>Jeux de la fourchette</title>
</head>
<body>  
    <div class="d-flex flex-column justif-content-center align-items-center">
        <div class="d-flex flex-column justif-content-center align-items-center mt-5 main w-75">
            <h1 class="mt-3">Devinez un chiffre</h1>
            <?=$form?>
            <br>
            <?=$msg?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>