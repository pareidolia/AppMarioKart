<?php

$racine = realpath(__DIR__ . "/../..");

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once "$racine/modele/ModelePersonnageDAO.php";

$idPersonnage = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$unPersonnage = ModelePersonnageDAO::getPersonnageById($idPersonnage);

$instance = new ModelePersonnageDAO(Connexion::getInstance());
$method = $_SERVER["REQUEST_METHOD"];

if($method === "GET")
{
    if(!$idPersonnage)
    {
        echo json_encode([  
            "message" => "ID invalide !"
        ]);
        exit;
    }
    
    if($unPersonnage != null)
    {
        echo json_encode($unPersonnage); // Permet de retourner le contenu d'un objet, d'un array sous format JSON
    }
    else
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Le personnage avec l'id $idPersonnage n'existe pas !"
        ]);
        exit;
    }
    // $personnages = ModelePersonnageDAO::readAll();
    // echo json_encode($personnages);
}

if($method === "POST") // Si le client a envoyé une requête avec la méthode POST
{
    $data = json_decode(file_get_contents("php://input"), true); // Permet de récupérer le JSON envoyé
    $arrPersonnage = count($data);
    if($arrPersonnage === 6)
    {

        $newPersonnage = $instance->addPersonnage(new Personnage(
            $data["nom"],
            $data["categoriePoids"],
            $data["vitesse"],
            $data["acceleration"],
            $data["maniabilite"],
            $data["imageUrl"]
        ));

        echo json_encode([
            "status" => "ok !",
            "message" => "Personnage créé avec succès !"
        ]);
        exit;
    }
    else
    {
        echo json_encode([
            "status" => "Erreur.",
            "message" => "Le personnage n'a pas pu être crée"
        ]);
        exit;
    }
}

if($method === "PUT")
{
    if(!$idPersonnage)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unPersonnage === null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Personnage introuvable !"
        ]);
        exit;
    }
    else
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if(!is_array($data) || !isset($data['nom'], $data['categoriePoids'], $data['vitesse'], $data['acceleration'], $data['maniabilite'], $data['imageUrl']))
        {
            echo json_encode([
                "status" => "Erreur",
                "message" => "Données invalides pour la mise à jour"
            ]);
            exit;
        }

        $personnageModifie = new Personnage(
            $data['nom'],
            $data['categoriePoids'],
            $data['vitesse'],
            $data['acceleration'],
            $data['maniabilite'],
            $data['imageUrl']
        );
        $personnageModifie->setId($idPersonnage);

        $success = $instance->editPersonnage($personnageModifie);

        if($success)
        {
            echo json_encode([
                "status" => "ok !",
                "message" => "Personnage modifié avec succès !"
            ]);
        }
        else
        {
            echo json_encode([
                "status" => "Erreur",
                "message" => "La modification a échoué"
            ]);
        }
        exit;
    }
}

if($method === "DELETE")
{
    if(!$idPersonnage)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unPersonnage ===  null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Personnage introuvable !"
        ]);
        exit;
    }
    else
    {
        $deletePersonnage = $instance->deletePersonnage($unPersonnage);
        echo json_encode([
            "status" => "ok !",
            "message" => "Personnage supprimé avec succès !"
        ]);
        exit;
    }
}