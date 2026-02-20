<?php

try {
    $db = new PDO(
        'mysql:host=localhost;dbname=projet_blog;charset=utf8',
        'root',
        '', //Nom de l'utilisateur, mot de passe
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]//active la gestion des erreurs
    );
    
    
} catch (Exception $e) {

    echo "Connection refuée ", $e;
    exit();
}

?>
