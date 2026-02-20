<?php
require "connect.php"; 
require "security.php";


$message = "";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $id = $_SESSION["id"];
            require "connect.php";
            $requete = "DELETE FROM user WHERE id=:id";
            $data = $db->prepare($requete);
            $data->execute([
                'id'=>$id
            ]);
        header("location: index.php");
        }

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppression d'un utilisateur</title>
    <link rel="stylesheet" href="css/style_accueil.css">

</head>
<body>
    <header><a href="compte.php">Retour au compte</a></header>

    <main>
    <h1>Vous nous quitter définitivement ?</h1>
    <?= $message;?>
    <form action="#" method="post">
        <input type="submit" value="Supprimer mon compte ! ">
    </form>

</main>
<?php include "footer.php";?>
    <style>
        label,[type="submit"]{
            display:block;
            margin-top:12px;
        }
    </style>
</body>
</html>
