<?php

class Routeur
{
    //Attributs
    private static $lesActions = array(
        'defaut' => 'ctrlAccueil.php',

        'inscrire_auth' => 'ctrlInscrire.php',
        'connecter_auth' => 'ctrlConnecter.php',
        'deconnecter_auth' => 'ctrlDeconnecter.php',
        'supprimer_auth' => 'ctrlDeleteAcc.php',
        'reset_auth' => 'ctrlResetPassword.php',

        'listePersonnage_personnage' => 'ctrlListePersonnages.php',
        'detailPersonnage_personnage' => 'ctrlDetailPersonnage.php',

        'listeObjet_objet' => 'ctrlListeObjets.php',
        'detailObjet_objet' => 'ctrlDetailObjet.php',

        'listeKart_kart' => 'ctrlListeKarts.php',
        'detailKart_kart' => 'ctrlDetailKart.php',

        'listeCup_cup' => 'ctrlListeCups.php',
        'detailCup_cup' => 'ctrlDetailCup.php',

        'listeCircuit_circuit' => 'ctrlListeCircuitsByCup.php',
        'detailCircuit_circuit' => 'ctrlDetailCircuit.php',

        'crud_crud' => 'ctrlCrud.php',
        'crudPersonnage_crud' => 'ctrlCrudPersonnage.php',
        'crudObjet_crud' => 'ctrlCrudObjet.php',
        'crudKart_crud' => 'ctrlCrudKart.php',
        'crudCircuit_crud' => 'ctrlCrudCircuit.php',
        'crudCup_crud' => 'ctrlCrudCup.php'
        ); 
    
        
    //Fonction qui retourne le fichier controleur à utiliser
    public static function getController($action){

        $controleur = self::$lesActions["defaut"];

        //Permet de vérifier que l'action existe et renvoie le nom du contrôleur PHP    
        if (array_key_exists ( $action , self::$lesActions )){
            $controleur = self::$lesActions[$action];
            if(str_ends_with($action, "_auth"))
            {
                $controleur = "auth/".$controleur;
            }
            elseif(str_ends_with($action, "_personnage"))
            {
                $controleur = "personnage/".$controleur;
            }
            elseif(str_ends_with($action, "_objet"))
            {
                $controleur = "objet/".$controleur;
            }
            elseif(str_ends_with($action, "_crud"))
            {
                $controleur = "crud/".$controleur;
            }
            elseif(str_ends_with($action, "_kart"))
            {
                $controleur = "kart/".$controleur;
            }
            elseif(str_ends_with($action, "_cup"))
            {
                $controleur = "cup/".$controleur;
            }
            elseif(str_ends_with($action, "_circuit"))
            {
                $controleur = "circuit/".$controleur;
            }
        }
        // Toujours renvoyer le nom du contrôleur (cas par défaut ou cas trouvé)
        return $controleur;
    }
}