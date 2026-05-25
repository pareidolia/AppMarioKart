<?php

$racine = realpath(__DIR__ . "/../..");

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once "$racine/modele/ModeleCupDAO.php";
include_once "$racine/modele/ModeleCircuitDAO.php";

$idCup = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$uneCup = ModeleCupDAO::findById($idCup);

$instance = new ModeleCupDAO(Connexion::getInstance());
$method = $_SERVER["REQUEST_METHOD"];

if($method === "GET")
{
    if(!$idCup)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($uneCup != null)
    {
        echo json_encode($uneCup);
    }
    else
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "La coupe avec l'id $idCup n'existe pas !"
        ]);
        exit;
    }
}

if($method === "POST")
{
    $data = json_decode(file_get_contents("php://input"), true);
    $arrCup = count($data);
    if($arrCup === 2)
    {
        $newUser = $instance->addCup(new Cup(
            $data["nom"],
            $data["imageUrl"]
        ));

        echo json_encode([
            "status" => "ok !",
            "message" => "Coupe créée avec succès !"
        ]);
        exit;
    }
    else
    {
        echo json_encode([
            "status" => "Erreur.",
            "message" => "La coupe n'a pas pu être créee"
        ]);
        exit;
    }
}

if($method === "PUT")
{
    if(!$idCup)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($uneCup === null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Coupe introuvable !"
        ]);
        exit;
    }
    else
    {
        $editPersonnage = $instance->editCup($uneCup);
        echo json_encode([
            "status" => "ok !",
            "message" => "Coupe modifiée avec succès !"
        ]);
        exit;
    }
}

if($method === "DELETE")
{
    if(!$idCup)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($uneCup ===  null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Coupe introuvable !"
        ]);
        exit;
    }
    else
    {
        $deletePersonnage = $instance->deleteCup($uneCup);
        echo json_encode([
            "status" => "ok !",
            "message" => "Coupe supprimée avec succès !"
        ]);
        exit;
    }
}

