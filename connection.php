<?php

$message = "";
//Vérifier si j'ai toutes les informations
if($_SERVER["REQUEST_METHOD"]==="POST"){
    //On vérifie que les champs existent
    if(empty($_POST["nom"])|| empty($_POST["mail"])||empty($_POST["mail"])
        ){
            $message = "Tous les champs doivent être remplis.";
        }else{
    $name = trim($_POST['nom']);
    $mail = trim($_POST['mail']);
    $password = $_POST["password"];

    if(!filter_var($mail,FILTER_VALIDATE_EMAIL)){
        echo "Le mail n'est pas valide";
    }else{
        try {
            require "connect.php";
        $pwd=$db->prepare("SELECT password,id FROM user_blog WHERE surname=:name AND mail=:mail");

        $pwd->execute(array(
            'name'=>$name,
            'mail'=>$mail
            ));

        $result = $pwd-> fetch();
        if($result === false){
            $message = "Mail ou Pseudo incorrecte.";
        }else{
            if(password_verify($password,$result['password'])){
                $message = "Utilisateur connecté aves succès !";
                session_start();
                $_SESSION['id']=$result["id"];
                //Retourne sur index.php    
                header('Location: compte.php');
            }
        } }catch (PDOExeption $e) {
                $message = "Erreur lors de l'enregistrement !";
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
    <title>Connection d'un utilisateur</title>
    <link rel="stylesheet" href="css/style_accueil.css">
</head>
<body>
    <h1>On se connecte</h1>
    <?= $message;?>
    <form action="#" method="post" enctype="multipart/form-data">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" placeholder="Votre nom">
        <label for="mail">Email :</label>
        <input type="text" name="mail" id="mail" placeholder="Votre mail">
        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" placeholder="Votre mail">

        <input type="submit" value="Connexion ! ">
    </form>

    <style>
        label,[type="submit"]{
            display:block;
            margin-top:12px;
        }
    </style>

    <?php include "footer.php";?>
</body>
</html>
