<?php
global $racine;

include_once "$racine/modele/ModeleKartDAO.php";
include_once "$racine/modele/ModelePersonnageKartDAO.php";
require_once "$racine/bdd/Connexion.php";

$id = filter_input(INPUT_GET, 'id', FILTER_DEFAULT);

if($id != null)
{
    $unKart = ModeleKartDAO::getKartById($id);

    // Si le kart existe, charger ses personnages via le DAO relationnel
    if($unKart != null)
    {
        $instance = new ModelePersonnageKartDAO(Connexion::getInstance());
        $personnagesKart = $instance->getPersonnagesByKart($unKart);
        foreach($personnagesKart as $personnage)
        {
            $unKart->addPersonnage($personnage);
        }
    }

    $personnages = $unKart->getPersonnages();
    $personnagesStr = [];
    foreach($personnages as $personnage)
    {
        $personnagesStr[] = $personnage->getNom();
    }
    $personnagesStr = implode(", ", $personnagesStr);
}

include "$racine/views/vueEntete.php";

if($unKart != null)
{
    include "$racine/views/kart/vueDetailKart.php";
}
else
{
    include "$racine/views/vue404.php";
}

include "$racine/views/vuePied.php";