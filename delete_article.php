<?php
require "connect.php"; 
require "security.php"; 

$id_blog = $_GET['id']??0;


$message = "";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $id = $_SESSION["id"];
            require "connect.php";
            $requete = "DELETE FROM blog_blog WHERE id=:id";
            $data = $db->prepare($requete);
            $data->execute([
                'id'=>$id_blog
            ]);
        header("location: compte.php");
        }




$data=$db->prepare("SELECT * FROM blog_blog WHERE id=:id");
$data->execute(array('id'=>$id_blog));
$result = $data-> fetch();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppression d'un article</title>
    <link rel="stylesheet" href="css/style_accueil.css">

</head>
<body>
    <header>
        <a href="compte.php">Retour au compte</a>
        <a href="update_blog.php">Retour aux articles</a>
    </header>

    <main>
    <h1>On Supprime <?=$result['title']?>?</h1>
    <?= $message;?>
    <form action="#" method="post">
        <input type="submit" value="Supprimer l'article ! ">
    </form>

    <style>
        label,[type="submit"]{
            display:block;
            margin-top:12px;
        }
    </style>
</main>
    <?php include "footer.php";?>
</body>
</html>
