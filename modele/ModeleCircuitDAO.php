<?php
global $racine;

include_once "$racine/classes/Circuit.php";
require_once "$racine/bdd/Connexion.php";
require_once "$racine/modele/ModeleCupDAO.php";

class ModeleCircuitDAO
{
    private PDO $login;
    private static $lesCircuits;

    public function __construct(PDO $login)
    {
        $this->login = $login;
    }
    
    public function addCircuit(Circuit $circuit, Cup $cup)
    {
        $sql = "INSERT INTO Circuit(nom, difficulte, longueur, idCup, imageUrl) VALUES (:nom, :difficulte, :longueur, :idCup, :imageUrl)";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'nom' => $circuit->getNom(),
            'difficulte' => $circuit->getDifficulte(),
            'longueur' => $circuit->getLongueur(),
            'idCup' => $cup->getId(),
            'imageUrl' => $circuit->getImageUrl()
        ]);
    }

    public function editCircuit(Circuit $circuit)
    {
        $sql = "UPDATE Circuit SET nom = :nom,
        difficulte = :difficulte,
        longueur = :longueur,
        imageUrl = :imageUrl
        WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'id' => $circuit->getId(),
            'nom' => $circuit->getNom(),
            'difficulte' => $circuit->getDifficulte(),
            'longueur' => $circuit->getLongueur(),
            'imageUrl' => $circuit->getImageUrl()
        ]);
    }

    public function deleteCircuit(Circuit $circuit)
    {
        $sql = "DELETE FROM Circuit WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'id' => $circuit->getId()
        ]);
    }

    public static function readAll()
    {
        self::$lesCircuits = self::chargerCircuits();
        return self::$lesCircuits;
    }

    public static function getCircuitById($idCircuit)
    {
        self::$lesCircuits = self::chargerCircuits();
        $unCircuit = null;
        foreach(self::$lesCircuits as $object)
        {
            if($object->getId() == $idCircuit)
            {
                $unCircuit = $object;
            }
        }
        return $unCircuit;
    }

    public function findById($idCircuit)
    {
        $sql = "SELECT * FROM Circuit WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        $stmt->execute([
            'id' => $idCircuit
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$row)
        {
            return null;
        }

        $circuit = new Circuit($row['nom'], $row['difficulte'],
            $row['longueur'], $row['imageUrl']);

        $circuit->setId($row['id']);

        return $circuit;
    }

    public function findByCupId($idCup)
    {
        $result = new ArrayObject();

        try
        {
            $sql = "SELECT * FROM Circuit WHERE idCup = :idCup";
            $stmt = $this->login->prepare($sql);
            $stmt->execute([
                'idCup' => $idCup
            ]);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
            {
                $circuit = new Circuit($row['nom'], $row['difficulte'],
                    $row['longueur'], $row['imageUrl']);

                $circuit->setId($row['id']);
                $result->append($circuit);
            }
            return $result;
        }
        catch(PDOException $error)
        {
            echo 'Erreur ! : ' . $error->getMessage();
            die();
        }
    }

    private static function chargerCircuits()
    {
        $result = new ArrayObject();

        $sql = "SELECT * FROM Circuit ORDER BY 1";
        try
        {
            $cursor = Connexion::getInstance()->query($sql);

            while($row = $cursor->fetch(PDO::FETCH_ASSOC))
            {
                $unCircuit = new Circuit($row['nom'], $row['difficulte'],
                    $row['longueur'], $row['imageUrl']);

                $unCircuit->setId($row['id']);
                $unCircuit->setIdCup($row['idCup']);
                $result->append($unCircuit);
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
