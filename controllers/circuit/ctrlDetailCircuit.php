<?php
global $racine;

include_once "$racine/modele/ModeleCircuitDAO.php";

$id = filter_input(INPUT_GET, 'id', FILTER_DEFAULT);

if($id != null)
{
    $unCircuit = ModeleCircuitDAO::getCircuitById($id);
}

include "$racine/views/vueEntete.php";

if($unCircuit != null)
{
    include "$racine/views/circuit/vueDetailCircuit.php";
}
else
{
    include "$racine/views/vue404.php";
}

include "$racine/views/vuePied.php";