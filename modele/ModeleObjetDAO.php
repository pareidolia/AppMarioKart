<?php
global $racine;

include_once "$racine/classes/Objet.php";
require_once "$racine/bdd/Connexion.php";

class ModeleObjetDAO
{
    private PDO $login;
    private static $lesObjets;

    public function __construct(PDO $login)
    {
        $this->login = $login;
    }

    public function addObjet(Objet $objet)
    {
        $sql = "INSERT INTO Objet(nom, effet, rarete, imageUrl) VALUES (:nom, :effet, :rarete, :imageUrl)";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'nom' => $objet->getNom(),
            'effet' => $objet->getEffet(),
            'rarete' => $objet->getRarete(),
            'imageUrl' => $objet->getImageUrl()
        ]);
    }

    public function editObjet(Objet $objet)
    {
        $sql = "UPDATE Objet SET nom = :nom,
        effet = :effet,
        rarete = :rarete,
        imageUrl = :imageUrl
        WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'id' => $objet->getId(),
            'nom' => $objet->getNom(),
            'effet' => $objet->getEffet(),
            'rarete' => $objet->getRarete(),
            'imageUrl' => $objet->getImageUrl()
        ]);
    }

    public function deleteObjet(Objet $objet)
    {
        $sql = "DELETE FROM Objet WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'id' => $objet->getId()
        ]);
    }

    public static function readAll()
    {
        self::$lesObjets = self::chargerObjets();
        return self::$lesObjets;
    }

    public static function getObjetById($idObjet)
    {
        self::$lesObjets = self::chargerObjets();
        $unObjet = null;
        foreach(self::$lesObjets as $object)
        {
            if($object->getId() == $idObjet)
            {
                $unObjet = $object;
            }
        }
        return $unObjet;
    }

    private static function chargerObjets()
    {
        $result = new ArrayObject();

        $sql = "SELECT * FROM Objet ORDER BY 1";
        try
        {
            $cursor = Connexion::getInstance()->query($sql);

            while($row = $cursor->fetch(PDO::FETCH_ASSOC))
            {
                $unObjet = new Objet($row['nom'], $row['effet'], $row['rarete'], $row['imageUrl']);
                $unObjet->setId($row['id']);

                $result->append($unObjet);
            }
            return $result;
        }
        catch(PDOException $error)
        {
            echo 'Erreur ! : ' . $error->getMessage();
            die();
        }
    }
}