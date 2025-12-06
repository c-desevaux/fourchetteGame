<?php
    //Jeu de la fourchette

    session_start();
    $form="<form></form>";
    $msg="";
    $nbr="";

    if(!isset($_POST["diff"])){
        $form ="<p>Entre: </p>
        <form method='POST'>
                    <select name='diff'>
                        <option value=10>0 - 10</option>
                        <option value=100>0 - 100</option>
                        <option value=1000>0 - 1000</option>
                        <option value=10000>0 - 10000</option>
                    </select>
                    <button type='submit'>Jouer</button>
                </form>";

    }   
    if(!isset($_SESSION["nbr"]) && isset($_POST["diff"])){
        $_SESSION["nbr"]= rand(0, $_POST["diff"]);             //Generer un chiffre aléatoire
        $_SESSION["high"] = $_POST["diff"];
        $_SESSION["low"] = 0;
        $_SESSION["tentative"] = 1;
        $_SESSION["computer"] = rand(0, $_POST["diff"]);
        
    }
        
    if(isset($_SESSION["nbr"])){
        $nbr = $_SESSION["nbr"];
        $tenta = $_SESSION["tentative"];
        $high = $_SESSION["high"];
        $low = $_SESSION["low"];
        $computer = $_SESSION["computer"];

        $msg = "<h2>Est ce que le chiffre est ".$computer." ?</h2>";
        
        $form = "<form method='POST'>
                    <button value=1 name='btn' type='submit'>+</button>
                    <button value=0 name='btn' type ='submit'>-</button>
                    <button value=-1 name='btn' type = 'submit'>=</button>
                </form>
                ";
        
        if(isset($_POST["btn"])){
            $btn = $_POST["btn"];
            if($btn == -1){
                if($nbr == $computer){
                    $msg= "<p>L'ordinateur a trouvé en ".$tenta." essais.</p>";
                    
                }else{
                    $msg= "<p>TRICHE</p>";
                }
                $form="<form><button autofocus>Recommencer</button></form>";
                unset($_SESSION["nbr"]);
                unset($_SESSION["tentative"]);
                unset($_SESSION["hight"]);
                unset($_SESSION["low"]);

            }else if($btn == 1){

                $low = $computer + 1;
                $computer = rand ($low, $high);
                $_SESSION["tentative"] = $tenta + 1;
                $_SESSION["low"] = $low;
                $msg = "<h2>Est ce que le chiffre est ".$computer." ?</h2>";
                $_SESSION["computer"] = $computer;
                
            }else if($btn == 0){
                $high = $computer - 1;
                $computer = rand ($low, $high);
                $_SESSION["tentative"] = $tenta + 1;
                $_SESSION["high"] = $high;
                $msg = "<h2>Est ce que le chiffre est ".$computer." ?</h2>";
                $_SESSION["computer"] = $computer;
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
   
    <title>Document</title>
</head>
<body>  
    <div class="d-flex flex-column justif-content-center align-items-center mt-5">
        <p>L'ordinateur essaie de deviner le chiffre: <?=$nbr?></p>
        <?=$msg?>
        <?=$form?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>