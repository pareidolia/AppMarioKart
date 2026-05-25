<?php
global $racine;

include_once "$racine/modele/ModeleObjetDAO.php";

$id = filter_input(INPUT_GET, 'id', FILTER_DEFAULT);

if($id != null)
{
    $unObjet = ModeleObjetDAO::getObjetById($id);
}

include "$racine/views/vueEntete.php";

if($unObjet != null)
{
    include "$racine/views/objet/vueDetailObjet.php";
}
else
{
    include "$racine/views/vue404.php";
}

include "$racine/views/vuePied.php";