<?php
session_start();

//Permet de connaitre la racine du projet
$racine = dirname(__FILE__);

//inclure le routeur
include "$racine/controllers/Routeur.php";

//Récupération de l'action à exécuter dans l'URL en méthode GET
$action = filter_input(INPUT_GET, 'action', FILTER_DEFAULT);
if (!isset($action)){
    $action = "defaut";
}

$publicActions = ['defaut', 'connecter_auth', 'inscrire_auth', 'reset_auth'];

if (!in_array($action, $publicActions) && !isset($_SESSION['user'])) {
    header("Location: index.php?action=connecter_auth");
    exit();
}

//Appel au routeur pour récupérer le controleur à appeler
$controleur = Routeur::getController($action);

//Inclure le bon controleur
include "$racine/controllers/$controleur";