<?php

$message = "";
//Vérifier si j'ai toutes les informations
if($_SERVER["REQUEST_METHOD"]==="POST"){
    //On vérifie que les champs existent
    if(empty(!(isset($_FILES['img']) && $_FILES['img']['error'] == UPLOAD_ERR_OK)|| $_POST["nom"])|| empty($_POST["mail"])||empty($_POST["mail"])
        ){
            $message = "Tous les champs doivent être remplis.";
        }else{
    $name = trim($_POST['nom']);
    $mail = trim($_POST['mail']);
    $info = getimagesize($_FILES['img']['tmp_name']);
    $password = $_POST["password"];

    if(!filter_var($mail,FILTER_VALIDATE_EMAIL)){
        echo "Le mail n'est pas valide";
    }else{
        if($info != false && ($info['mime'] == 'image/jpeg' || $info['mime'] == 'image/png' || $info['mime'] == 'image/webp') && ($_FILES['img']['size'] <= 1000000)){
            //Générer un nom de ficher UNIQUE pour éviter les doublons //récupère l'extension
            $name_file = uniqid().'.'.pathinfo($_FILES['img']['name'],PATHINFO_EXTENSION);
            //Déplacer le fichier temporaire vers le dossier de destination.
            //Du dossier tmp vers le nouveau dossier.
            if(move_uploaded_file($_FILES['img']['tmp_name'], 'img/'.$name_file)){
                $message = "<p> le fichier a été uploadé avec succès : <a href='img/$name_file'>$name_file</a></p>";
                $path = "img/$name_file";
                $passwordHash = password_hash($password,PASSWORD_DEFAULT);

        try {
            require "connect.php";
            $sql = "INSERT INTO user_blog(surname,mail,img,password) VALUES(:name,:mail,:img,:password)";
            $data = $db->prepare($sql);
            $data->execute(array(
                'name'=>$name,
                'mail'=>$mail,
                'img'=>$path,
                'password'=>$passwordHash
            ));
            $message = "Utilisateur enregistré aves succès !";

            //Retourne sur index.php    
            header("location: index.php");

        } catch (PDOExeption $e) {
            $message = "Erreur lors de l'enregistrement !";
        }
    }
}
}
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription d'un utilisateur</title>
    <link rel="stylesheet" href="css/style_accueil.css">
</head>
<body>
    <header>
        <a href="index.php">Accueil</a>
    </header>
    <h1>On s'inscrit</h1>
    <?= $message;?>
    <form action="#" method="post" enctype="multipart/form-data">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" placeholder="Votre nom">
        <label for="mail">Email :</label>
        <input type="text" name="mail" id="mail" placeholder="Votre mail">
        <label for="password">Mot de passe :</label>
        <input type="text" name="password" id="password" placeholder="Votre mail">
        <label for="img">Sélectionnez une image</label>
        <input type="file" name="img" id="img">

        <input type="submit" value="S'inscrire ! ">
    </form>
<?php include "footer.php";?>
    
</body>
</html>
