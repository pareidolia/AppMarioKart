<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarioKart - Accueil</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <?php
    include_once 'modele/ModeleUserDAO.php';
    
    if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'])
    {
        $username = $_SESSION['login'];
        $instance = new ModeleUserDAO(Connexion::getInstance());
        $user = $instance->getByLogin($username);
        echo "Bienvenue à toi " . '<span style="color:#FF0000;text-align:center;">'. $username .'</span>' . " !";
    }
    
    ?>
    <div class="container">
        <h1>MARIOKART 8 DELUXE</h1>
        <div class="lakitu"><img src="images/lakitu-removebg-preview.png"></div>
        <p class="description">
            Bienvenue dans cette petite application web inspirée de l’univers de <strong>Mario Kart 8 Deluxe</strong> !<br><br>
            Elle permet de gérer différents éléments du jeu comme les <strong>personnages</strong>, les <strong>karts</strong>,
            les <strong>circuits</strong>, les <strong>objets</strong> et même les <strong>championnats</strong>.
            <br><br>
            Tu peux ensuite accéder aux pages de gestion pour ajouter, modifier ou supprimer des données,
            comme si tu construisais ton propre “Mario Kart Manager”.
            <br><br>
            Elle permet également de gérer la gestion de comptes d'utilisateurs, dont la création d'un compte, la supression et la modification d'un mot de passe.
        </p>
    </div>
