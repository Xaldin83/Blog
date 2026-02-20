<?php
require "security.php";

$message = "";
//Vérifier si j'ai toutes les informations
if($_SERVER["REQUEST_METHOD"]==="POST"){
    //On vérifie que les champs existent
    if(empty($_POST["titre"])|| empty($_POST["texte"])
        ){
            $message = "Tous les champs doivent être remplis.";
        }else{
    $titre = htmlspecialchars(trim($_POST['titre']));
    $texte = htmlspecialchars(trim($_POST['texte']));
        try {
            require "connect.php";
            $sql = "INSERT INTO blog_blog(text,title,id_user) VALUES(:texte,:titre,:id_user)";
            $data = $db->prepare($sql);
            $data->execute(array(
                'titre'=>$titre,
                'texte'=>$texte,
                'id_user'=>$id
            ));
            $message = "Blog enregistré aves succès !";


            //Retourne sur index.php    
            header("location: compte.php");

        } catch (PDOExeption $e) {
            $message = "Erreur lors de l'enregistrement !";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Blog</title>
    <link rel="stylesheet" href="css/style_accueil.css">

</head>
<body>
    <header><a href="compte.php">Retour au compte</a></header>

    <main>
    <h1>Nouveau Blog</h1>
    <?= $message;?>
    <form action="#" method="post">
        <label for="titre">Titre :</label>
        <input type="text" name="titre" id="titre" placeholder="Titre du blog">
        <label for="texte">Texte :</label>
        <textarea name="texte" id="texte" placeholder="Texte du blog" cols = "100" rows = "30"></textarea>

        <input type="submit" value="Enregistrer">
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