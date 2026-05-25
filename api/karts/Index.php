<?php

$racine = realpath(__DIR__ . '/../..');

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once "$racine/modele/ModeleKartDAO.php";
include_once "$racine/modele/ModelePersonnageDAO.php";
include_once "$racine/modele/ModelePersonnageKartDAO.php";

$idKart = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$unKart = ModeleKartDAO::getKartById($idKart);

$instance = new ModeleKartDAO(Connexion::getInstance());
$instance2 = new ModelePersonnageDAO(Connexion::getInstance());
$instance3 = new ModelePersonnageKartDAO(Connexion::getInstance());
$method = $_SERVER["REQUEST_METHOD"];

if($method === "GET")
{
    if(!$idKart)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unKart != null)
    {
        $personnages = $instance3->getPersonnagesByKart($unKart);
        foreach($personnages as $personnage)
        {
            $unKart->addPersonnage($personnage);
        }
        echo json_encode($unKart);
    }
    else
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Le kart avec l'id $idKart n'existe pas !"
        ]);
        exit;
    }
}

if ($method === "POST")
{
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data["personnages"]) || !is_array($data["personnages"]))
    {
        echo json_encode(["message" => "Personnages manquants"]);
        exit;
    }

    $kart = new Kart(
        $data["nom"],
        $data["vitesse"],
        $data["acceleration"],
        $data["maniabilite"],
        $data["specifique"],
        $data["imageUrl"]
    );

    $instance->addKart($kart);
    $kart->setId(Connexion::getInstance()->lastInsertId());

    foreach ($data["personnages"] as $idPersonnage)
    {
        $personnage = $instance2->findById($idPersonnage);

        if ($personnage !== null)
        {
            $instance3->addPersonnageKart($personnage, $kart);
        }
    }

    echo json_encode([
        "status" => "ok",
        "message" => "Kart créé avec ses personnages"
    ]);
}


if($method === "PUT")
{
    if(!$idKart)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unKart === null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Kart introuvable !"
        ]);
        exit;
    }
    else
    {
        $editKart = $instance->editKart($unKart);
        echo json_encode([
            "status" => "ok !",
            "message" => "Kart modifié avec succès !"
        ]);
    }
}

if($method === "DELETE")
{
    if(!$idKart)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unKart === null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Kart introuvable !"
        ]);
        exit;
    }
    else
    {
        $deleteKart = $instance->deleteKart($unKart);
        echo json_encode([
            "status" => "ok !",
            "message" => "Kart supprimé avec succès !"
        ]);
    }
}