<?php
global $racine;

include_once "$racine/classes/Personnage.php";
require_once "$racine/bdd/Connexion.php";

class ModelePersonnageDAO
{
    private PDO $login;
    private static $lesPersonnages;

    public function __construct(PDO $login)
    {
        $this->login = $login;
    }
    
    public function addPersonnage(Personnage $personnage)
    {
        $sql = "INSERT INTO Personnage(nom, categoriePoids, vitesse, acceleration, maniabilite, imageUrl) VALUES (:nom, :categoriePoids, :vitesse, :acceleration, :maniabilite, :imageUrl)";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'nom' => $personnage->getNom(),
            'categoriePoids' => $personnage->getCategoriePoids(),
            'vitesse' => $personnage->getVitesse(),
            'acceleration' => $personnage->getAcceleration(),
            'maniabilite' => $personnage->getManiabilite(),
            'imageUrl' => $personnage->getImageUrl()
        ]);
    }

    public function editPersonnage(Personnage $personnage)
    {
        $sql = "UPDATE Personnage SET nom = :nom,
        categoriePoids = :categoriePoids,
        vitesse = :vitesse,
        acceleration = :acceleration,
        maniabilite = :maniabilite,
        imageUrl = :imageUrl
        WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'id' => $personnage->getId(),
            'nom' => $personnage->getNom(),
            'categoriePoids' => $personnage->getCategoriePoids(),
            'vitesse' => $personnage->getVitesse(),
            'acceleration' => $personnage->getAcceleration(),
            'maniabilite' => $personnage->getManiabilite(),
            'imageUrl' => $personnage->getImageUrl()
        ]);
    }

    public function deletePersonnage(Personnage $personnage)
    {
        $sql = "DELETE FROM Personnage WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'id' => $personnage->getId()
        ]);
    }

    public static function readAll()
    {
        self::$lesPersonnages = self::chargerPersonnages();
        return self::$lesPersonnages;
    }

    public static function getPersonnageById($idPersonnage)
    {
        self::$lesPersonnages = self::chargerPersonnages();
        $unPersonnage = null;
        foreach(self::$lesPersonnages as $object)
        {
            if($object->getId() == $idPersonnage)
            {
                $unPersonnage = $object;
            }
        }
        return $unPersonnage;
    }

    private static function chargerPersonnages()
    {
        $result = new ArrayObject();

        $sql = "SELECT * FROM Personnage ORDER BY 1";
        try
        {
            $cursor = Connexion::getInstance()->query($sql);

            while($row = $cursor->fetch(PDO::FETCH_ASSOC))
            {
                $unPersonnage = new Personnage($row['nom'], $row['categoriePoids'],
                    $row['vitesse'], $row['acceleration'], $row['maniabilite'], $row['imageUrl']);

                $unPersonnage->setId($row['id']);
                $result->append($unPersonnage);
            }
            return $result;
        }
        catch(PDOException $error)
        {
            echo 'Erreur ! : ' . $error->getMessage();
            die();
        }
    }

    public static function findById($idPersonnage)
    {
        try
        {
            $sql = "SELECT * FROM Personnage WHERE id = :id";
            $cursor = Connexion::getInstance()->prepare($sql);
            $cursor->bindValue(':id', $idPersonnage, PDO::PARAM_INT);
            $cursor->execute();

            $row = $cursor->fetch(PDO::FETCH_ASSOC);

            if (!$row)
            {
                return null;
            }

            $unPersonnage = new Personnage($row['nom'], $row['categoriePoids'],
                $row['vitesse'], $row['acceleration'], $row['maniabilite'], $row['imageUrl']);
            $unPersonnage->setId($row['id']);
            return $unPersonnage;
        }
        catch(PDOException $error)
        {
            echo 'Erreur ! : ' . $error->getMessage();
            die();
        }
    }

    public function findNameById($idPersonnage)
    {
        try
        {
            $sql = "SELECT nom FROM Personnage WHERE id = :id";
            $stmt = $this->login->prepare($sql);
            $stmt->execute([
                'id' => $idPersonnage
            ]);

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$row)
            {
                return null;
            }

            return $row['nom'];
        }
        catch(PDOException $error)
        {
            echo 'Erreur ! : ' . $error->getMessage();
            die();
        }
    }

    public function findImageById($idPersonnage)
    {
        try
        {
            $sql = "SELECT imageUrl FROM Personnage WHERE id = :id";
            $stmt = $this->login->prepare($sql);
            $stmt->execute([
                'id' => $idPersonnage
            ]);

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$row)
            {
                return null;
            }
            
            return $row['imageUrl'];
        }
        catch(PDOException $error)
        {
            echo 'Erreur ! : ' . $error->getMessage();
            die();
        }
    }
}
