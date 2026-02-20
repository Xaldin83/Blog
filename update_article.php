<?php
require "connect.php"; 
require "security.php"; 

$id_blog = $_GET['id']??0;


$message = "";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    if (empty($_POST["titre"])|| empty($_POST["texte"])){
            $message = "Tous les champs doivent être remplis.";

        }else{
            $title = htmlspecialchars(trim($_POST['titre']));
            $text = htmlspecialchars(trim($_POST['texte']));
            $id = $_SESSION["id"];
            require "connect.php";
            $requete = "UPDATE blog_blog SET title = :title,text = :text WHERE id = :id";
            $data = $db->prepare($requete);
            $data->execute([
                'id'=>$id_blog,
                'title'=>$title,
                'text'=>$text
            ]);
        header("location: compte.php");
        }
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
    <title>Modification Blog</title>
    <link rel="stylesheet" href="css/style_accueil.css">

</head>
<body>
    <header>
        <a href="compte.php">Retour au compte</a>
        <a href="update_blog.php">Retour aux articles</a>
    </header>
    <main>
    <h1>Modifier le blog  "<?= $result['title']?>"</h1>
    <?= $message;?>
    <form action="#" method="post">
        <label for="titre">Titre :</label>
        <input type="text" name="titre" id="titre" placeholder="<?=$result['title']?>" >
        <label for="texte">Texte :</label>
        <textarea name="texte" id="texte" placeholder="Texte du blog" cols = "100" rows = "30"><?= $result['text']?></textarea>

        <input type="submit" value="Enregistrer">
    </form>
</main>
    <style>
        label,[type="submit"]{
            display:block;
            margin-top:12px;
        }
    </style>
    <?php include "footer.php";?>
</body>
</html>