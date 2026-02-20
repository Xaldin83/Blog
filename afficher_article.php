
<?php
require "security.php";
require "connect.php";

$id_blog = $_GET['id']??0;


$data=$db->prepare("SELECT * FROM blog_blog WHERE id=:id");
$data->execute(array('id'=>$id_blog));
$result = $data-> fetch();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$result["title"]?></title>
    <link rel="stylesheet" href="css/style_accueil.css">

</head>
<body>
    <header>
        <a href="compte.php">Retour au compte</a>
        <a href="afficher_articles.php">Retour aux articles</a>
    </header>
    <main>
        <h1><?=$result['title']?></h1>
        <p><?=$result['text']?></p>
    </main>
</body>
</html>