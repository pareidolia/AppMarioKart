<?php

$racine = realpath(__DIR__ . "/../..");

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once "$racine/modele/ModeleUserDAO.php";

$idUser = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$unUser = ModeleUserDAO::getUserById($idUser);

$instance = new ModeleUserDAO(Connexion::getInstance());
$method = $_SERVER["REQUEST_METHOD"];

if($method === "GET")
{
    if(!$idUser)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unUser != null)
    {
        echo json_encode($unUser);
    }
    else
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "L'utilisateur avec l'id $idUser n'existe pas !"
        ]);
        exit;
    }
}

if($method === "POST")
{
    $data = json_decode(file_get_contents("php://input"), true);
    $arrUser = count($data);
    if($arrUser === 2)
    {
        $newUser = $instance->addUser(new User(
            $data["login"],
            $data["password"]
        ));

        echo json_encode([
            "status" => "ok !",
            "message" => "Utilisateur créé avec succès !"
        ]);
        exit;
    }
    else
    {
        echo json_encode([
            "status" => "Erreur.",
            "message" => "L'utilisateur n'a pas pu être crée"
        ]);
        exit;
    }
}

if($method === "PUT")
{
    if(!$idUser)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unUser === null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Utilisateur introuvable !"
        ]);
        exit;
    }
    else
    {
        $editPersonnage = $instance->editUser($unUser);
        echo json_encode([
            "status" => "ok !",
            "message" => "Utilisateur modifié avec succès !"
        ]);
        exit;
    }
}

if($method === "DELETE")
{
    if(!$idUser)
    {
        echo json_encode([
            "message" => "ID invalide !"
        ]);
        exit;
    }

    if($unUser ===  null)
    {
        echo json_encode([
            "status" => "not ok !",
            "message" => "Utilisateur introuvable !"
        ]);
        exit;
    }
    else
    {
        $deletePersonnage = $instance->deleteUser($unUser);
        echo json_encode([
            "status" => "ok !",
            "message" => "Utilisateur supprimé avec succès !"
        ]);
        exit;
    }
}

