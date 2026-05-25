<?php

$racine = realpath(__DIR__ . "/../..");

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once "$racine/modele/ModeleCircuitDAO.php";
include_once "$racine/modele/ModeleCupDAO.php";

$idCircuit = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$unCircuit = ModeleCircuitDAO::getCircuitById($idCircuit);

$instance = new ModeleCircuitDAO(Connexion::getInstance());
$instance2 = new ModeleCupDAO(Connexion::getInstance());
$method = $_SERVER["REQUEST_METHOD"];

if($method === "GET")
{
    if(!$idCircuit)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unCircuit != null)
    {
        echo json_encode($unCircuit);
    }
    else
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Le circuit avec l'id $idCircuit n'existe pas !"
        ]);
        exit;
    }
}

if($method === "POST")
{
    $data = json_decode(file_get_contents("php://input"), true);
    $arrCircuit = count($data);
    if($arrCircuit === 5)
    {
        $newCircuit = $instance->addCircuit(new Circuit(
            $data["nom"],
            $data["difficulte"],
            $data["longueur"],
            $data["imageUrl"],

        ), $instance2::findById($data["idCup"]));

        echo json_encode([
            "status" => "ok !",
            "message" => "Circuit créé avec succès !"
        ]);
        exit;
    }
    else
    {
        echo json_encode([
            "status" => "Erreur.",
            "message" => "Le circuit n'a pas pu être crée"
        ]);
        exit;
    }
}

if($method === "PUT")
{
    if(!$idCircuit)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unCircuit === null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Circuit introuvable !"
        ]);
        exit;
    }
    else
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if(!is_array($data) || !isset($data['nom'], $data['difficulte'], $data['longueur'], $data['imageUrl']))
        {
            echo json_encode([
                "status" => "Erreur",
                "message" => "Données invalides pour la mise à jour"
            ]);
            exit;
        }

        $circuitModifie = new Circuit(
            $data['nom'],
            $data['difficulte'],
            $data['longueur'],
            $data['imageUrl']
        );
        $circuitModifie->setId($idCircuit);

        $success = $instance->editCircuit($circuitModifie);

        if($success)
        {
            echo json_encode([
                "status" => "ok !",
                "message" => "Circuit modifié avec succès !"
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
    if(!$idCircuit)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unCircuit ===  null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Circuit introuvable !"
        ]);
        exit;
    }
    else
    {
        $deletePersonnage = $instance->deleteCircuit($unCircuit);
        echo json_encode([
            "status" => "ok !",
            "message" => "Circuit supprimé avec succès !"
        ]);
        exit;
    }
}

