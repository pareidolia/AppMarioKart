<?php

$racine = realpath(__DIR__ . "/../..");

header("Content-Type: application-json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once "$racine/modele/ModeleObjetDAO.php";

$idObjet = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$unObjet = ModeleObjetDAO::getObjetById($idObjet);

$instance = new ModeleObjetDAO(Connexion::getInstance());
$method = $_SERVER["REQUEST_METHOD"];

if($method === "GET")
{
    if($unObjet != null)
    {
        echo json_encode($unObjet);
    }
    else
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Le personnage avec l'id $idObjet n'existe pas !"
        ]);
        exit;
    }
    // $objets = ModeleObjetDAO::readAll();
    // echo json_encode($objets);
}

if($method === "POST")
{
    $data = json_decode(file_get_contents("php://input"), true);
    $arrobjet = count($data);
    if($arrobjet === 4)
    {
        
        $newObjet = $instance->addObjet(new Objet(
            $data["nom"],
            $data["effet"],
            $data["rarete"],
            $data["imageUrl"]
        ));
        
        echo json_encode([
            "status" => "ok !",
            "message" => "Objet créé avec succès !"
        ]);
        exit;
    }
    else
    {
        echo json_encode([
            "status" => "Erreur.",
            "message" => "L'objet n'a pas pu être crée"
        ]);
        exit;
    }
}

if($method === "PUT")
{
    if(!$idObjet)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unObjet === null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Objet introuvable !"
        ]);
        exit;
    }
    else
    {
        $editObjet = $instance->editObjet($unObjet);
        echo json_encode([
            "status" => "ok !",
            "message" => "Objet modifié avec succès !",
        ]);
        exit;
    }
}

if($method === "DELETE")
{
    if(!$idObjet)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unObjet === null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Objet introuvable !"
        ]);
        exit;
    }
    else
    {
        $deleteObjet = $instance->deleteObjet($unObjet);
        echo json_encode([
            "status" => "ok !",
            "message" => "Objet supprimé avec succès !"
        ]);
        exit;
    }
}