<?php
require "security.php";

$data=$db->prepare("SELECT * FROM user_blog WHERE id=:id");

$data->execute(array('id'=>$id));

$result = $data-> fetch();

?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$result["surname"]?></title>
    <link rel="stylesheet" href="css/style_accueil.css">

</head>
<body>
    <header></header>
<main>
    <article>
        <img src="<?=$result['img']?>" alt="Photo de profil">
        <h1>Bien le bonjour,<br> <?=$result["surname"]?></h1>
    </article>

    <p>Que faire aujourd'hui?</p>
    <div>
        <a href="newblog.php">Nouveau blog</a>
        <a href="update_blog.php">Modifier un blog</a>
        <a href="afficher_articles.php">Afficher les articles</a>


        <a href="delete.php">Supprimer</a>
        <a href="update.php">Modifier</a>
        <a href="deconnexion.php">Déconnexion</a>
    </div>
</main>

<?php include "footer.php";?>
</body>