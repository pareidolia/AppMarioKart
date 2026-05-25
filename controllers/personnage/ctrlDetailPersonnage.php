<?php
global $racine;

include_once "$racine/modele/ModelePersonnageDAO.php";

$id = filter_input(INPUT_GET, 'id', FILTER_DEFAULT);

if($id != null)
{
    $unPersonnage = ModelePersonnageDAO::getPersonnageById($id);
}

include "$racine/views/vueEntete.php";

if($unPersonnage != null)
{
    include "$racine/views/personnage/vueDetailPersonnage.php";
}
else
{
    include "$racine/views/vue404.php";
}

include "$racine/views/vuePied.php";