<?php

require "connect.php"; 
require "security.php";


$data=$db->prepare("SELECT * FROM blog_blog");
$data->execute();
$result = $data-> fetchAll();


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les articles</title>
    <link rel="stylesheet" href="css/style_accueil.css">

</head>
<body>
    <header><a href="compte.php">Retour au compte</a></header>
<main>
    <h1> Liste des articles</h1>
    <div id="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre de l'article</th>
                    <th>Texte de l'article</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach($result as $cle=>$valeur){
                    if(strlen($valeur['text'])>100){
                        $texte = substr($valeur['text'],0,100)."...";
                    }else{
                         $texte = substr($valeur['text'],0,100);}
                        ?>
                <tr>
                    <td><?=$valeur['id']?></td>
                    <td><?=$valeur['title']?></td>
                    <td><?=$texte?></td>
                    <td class="actions">
                        <a href="afficher_article.php?id=<?=$valeur['id']?>" class="edit-link">Afficher</a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</main>


<?php include "footer.php";?>