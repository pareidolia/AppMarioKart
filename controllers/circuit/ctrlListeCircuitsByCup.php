<?php
global $racine;

include_once "$racine/modele/ModeleCircuitDAO.php";

$idCup = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$connexion = new ModeleCircuitDAO(Connexion::getInstance());
$listeCircuits = $connexion->findByCupId($idCup);


$page = filter_input(INPUT_GET, 'page', FILTER_SANITIZE_NUMBER_INT);
$maximumItems = count($listeCircuits);
$itemsParPage = 4;

$pagesMaximum = ceil($maximumItems / $itemsParPage);

if($page > $pagesMaximum)
{
    $page = $pagesMaximum;
}

if($page < 1)
{
    $page = 1;
}

$debut = ($page - 1) * $itemsParPage;
$fin = $debut + $itemsParPage;

if($fin > $maximumItems)
{
    $fin = $maximumItems;
}

//Préparation des numéros de page à afficher
$page1 = $page;
$page2 = $page + 1;
$page3 = $page + 2;

$precedente = true;
if($page1 == 1)
{
    $precedente = false;
}

$suivante = true;
if($page1 >= $pagesMaximum || $page2 >= $pagesMaximum || $page3 >= $pagesMaximum)
{
    $suivante = false;
}

include "$racine/views/vueEntete.php";
include "$racine/views/circuit/vueListeCircuitsByCup.php";
include "$racine/views/vuePied.php";