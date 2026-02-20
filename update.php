<?php

require "connect.php"; 
require "security.php";

$message = "";
//Vérifier si j'ai toutes les informations
if($_SERVER["REQUEST_METHOD"]==="POST"){
    //On vérifie que les champs existent
    if (empty($_POST["nom"])|| empty($_POST["mail"]) || empty($_POST["password"])){
            $message = "Tous les champs doivent être remplis.";
    }else{
        $name = trim($_POST['nom']);
        $mail = trim($_POST['mail']);
        $password = $_POST['password'];
        require "connect.php";
        $psw = $db->prepare("SELECT password FROM user_blog WHERE id=:id");
        $psw->execute(array('id'=>$id));
        
        $result = $psw-> fetch();


        if(!filter_var($mail,FILTER_VALIDATE_EMAIL)){
            echo "Le mail n'est pas valide";
        }else{
            if(password_verify($password,$result['password'])){
                try {
                    if(empty(!(isset($_FILES['img']) && $_FILES['img']['error'] == UPLOAD_ERR_OK))){
                        $info = getimagesize($_FILES['img']['tmp_name']);
                        if($info != false && ($info['mime'] == 'image/jpeg' || $info['mime'] == 'image/png' || $info['mime'] == 'image/webp') && ($_FILES['img1']['size'] <= 1000000)){
                            //Générer un nom de ficher UNIQUE pour éviter les doublons //récupère l'extension
                            $name_file = uniqid().'.'.pathinfo($_FILES['img']['name'],PATHINFO_EXTENSION);
                            //Déplacer le fichier temporaire vers le dossier de destination.
                            //Du dossier tmp vers le nouveau dossier.
                            if(move_uploaded_file($_FILES['img']['tmp_name'], 'img/'.$name_file)){
                                $message = "<p> le fichier a été uploadé avec succès : <a href='img/$name_file'>$name_file</a></p>";
                                $path = "img/$name_file";
                                $sql = $db->prepare("UPDATE user_blog SET surname = :name,mail = :mail,img = :img WHERE id = :id");
                                $sql->execute(array(
                                    'name'=>$name,
                                    'mail'=>$mail,
                                    'img'=>$path,
                                    'id'=>$id
                                ));
                            }
                        }
                    }else{
                        $sql =$db->prepare("UPDATE user_blog SET surname = :name,mail = :mail WHERE id = :id");
                        $sql->execute(array(
                            'name'=>$name,
                            'mail'=>$mail,
                            'id'=>$id
                            ));
                        }
                    

                    if(empty($_POST["newpassword"])){
                        $message="Nouveau mot de passe vide.";
                    }else{
                        $newpassword = $_POST['newpassword'];
                        $sql =$db->prepare("UPDATE user_blog SET password = :password WHERE id = :id");
                        $sql->execute(array(
                            'password'=>password_hash($newpassword,PASSWORD_DEFAULT),
                            'id'=>$id
                            ));
                    }

                    
                    $message = "Utilisateur modifié aves succès !";

                    //Retourne sur index.php    
                    header("location: compte.php");

                } catch (PDOExeption $e) {
                    $message = "Erreur lors de l'enregistrement !";
                }
            }else{
                $message = "Mot de passe incorrecte.";
            }
        }
    }
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style_accueil.css">

</head>
<body>
    <header><a href="compte.php">Retour au compte</a></header>

    <main>
    <h1>On modifie</h1>
    <?= $message;?>
    <form action="#" method="post" enctype="multipart/form-data">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" placeholder="Votre nom">
        <label for="mail">Email :</label>
        <input type="text" name="mail" id="mail" placeholder="Votre mail">
        <label for="password">Mot de passe :</label>
        <input type="text" name="password" id="password" placeholder="Votre mot de passe">
        <label for="newpassword">Nouveau mot de passe :</label>
        <input type="text" name="newpassword" id="newpassword" placeholder="Votre nouveau mot de passe">
        <label for="img">Sélectionnez une image</label>
        <input type="file" name="img" id="img">

        <input type="submit" value="Modifier ! ">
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
