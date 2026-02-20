<?php

require "connect.php"; 
require "security.php";

$data=$db->prepare("SELECT * FROM blog_blog WHERE id_user=:id");
$data->execute(array('id'=>$id));
$result = $data-> fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Touts les blogs</title>
    <link rel="stylesheet" href="css/style_accueil.css">

</head>
<body>
    <header><a href="compte.php">Retour au compte</a></header>
<main>
    <h1> Liste des articles que vous avez écrit </h1>
    <div id="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre de l'article</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach($result as $cle=>$valeur){?>
                <tr>
                    <td><?=$valeur['id']?></td>
                    <td><?=$valeur['title']?></td>
                    <td class="actions">
                        <a href="update_article.php?id=<?=$valeur['id']?>" class="edit-link">Modifier</a>
                        <a href="delete_article.php?id=<?=$valeur['id']?>" class="delete-link">Supprimer</a>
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

</body>
