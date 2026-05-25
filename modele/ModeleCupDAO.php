<?php
global $racine;

include_once "$racine/classes/Cup.php";
require_once "$racine/bdd/Connexion.php";

class ModeleCupDAO
{
    private PDO $login;
    private static $lesCups;

    public function __construct(PDO $login)
    {
        $this->login = $login;
    }
    
    public function addCup(Cup $cup)
    {
        $sql = "INSERT INTO Cup(nom, imageUrl) VALUES (:nom, :imageUrl)";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'nom' => $cup->getNom(),
            'imageUrl' => $cup->getImageUrl()
        ]);
    }

    public function editCup(Cup $cup)
    {
        $sql = "UPDATE Cup SET nom = :nom,
        imageUrl = :imageUrl
        WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'id' => $cup->getId(),
            'nom' => $cup->getNom(),
            'imageUrl' => $cup->getImageUrl()
        ]);
    }

    public function deleteCup(Cup $cup)
    {
        $sql = "DELETE FROM Cup WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'id' => $cup->getId()
        ]);
    }

    public static function readAll()
    {
        self::$lesCups = self::chargerCups();
        return self::$lesCups;
    }

    public static function getCupById($idCup)
    {
        self::$lesCups = self::chargerCups();
        $uneCup = null;
        foreach(self::$lesCups as $object)
        {
            if($object->getId() == $idCup)
            {
                $uneCup = $object;
            }
        }
        return $uneCup;
    }

    private static function chargerCups()
    {
        $result = new ArrayObject();

        $sql = "SELECT * FROM Cup ORDER BY 1";
        try
        {
            $cursor = Connexion::getInstance()->query($sql);

            while($row = $cursor->fetch(PDO::FETCH_ASSOC))
            {
                $uneCup = new Cup($row['nom'], $row['imageUrl']);

                $uneCup->setId($row['id']);
                $result->append($uneCup);
            }
            return $result;
        }
        catch(PDOException $error)
        {
            echo 'Erreur ! : ' . $error->getMessage();
            die();
        }
    }

    public static function findById($id)
    {
        try {
            $sql = "SELECT * FROM Cup WHERE id = :id";
            $cursor = Connexion::getInstance()->prepare($sql);
            $cursor->bindValue(':id', $id, PDO::PARAM_INT);
            $cursor->execute();

            $row = $cursor->fetch(PDO::FETCH_ASSOC);

            if (!$row)
            {
                return null;
            }

            $uneCup = new Cup($row['nom'], $row['imageUrl']);
            $uneCup->setId($row['id']);

            // Récupérer les circuits de cette Cup
            $modeleCircuit = new ModeleCircuitDAO(Connexion::getInstance());
            $circuits = $modeleCircuit->findByCupId($row['id']);
            foreach ($circuits as $circuit)
            {
                $uneCup->addCircuit($circuit); // ArrayObject
            }

            return $uneCup;
        }
        catch(PDOException $error)
        {
            echo 'Erreur ! : ' . $error->getMessage();
            die();
        }
    }

}
