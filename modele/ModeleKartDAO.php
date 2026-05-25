<?php
global $racine;

include_once "$racine/classes/Kart.php";
require_once "$racine/bdd/Connexion.php";
require_once "$racine/modele/ModelePersonnageDAO.php";

class ModeleKartDAO
{
    private PDO $login;
    private static $lesKarts;

    public function __construct(PDO $login)
    {
        $this->login = $login;
    }

    public function addKart(Kart $kart)
    {
        $sql = "INSERT INTO Kart(nom, vitesse, acceleration, maniabilite, specifique, imageUrl) VALUES (:nom, :vitesse, :acceleration, :maniabilite, :specifique, :imageUrl)";
        $stmt = $this->login->prepare($sql);

        return $stmt->execute([
            'nom' => $kart->getNom(),
            'vitesse' => $kart->getVitesse(),
            'acceleration' => $kart->getAcceleration(),
            'maniabilite' => $kart->getManiabilite(),
            'specifique' => $kart->isSpecifique(),
            'imageUrl' => $kart->getImageUrl()
        ]);
    }

    public function editKart(Kart $kart)
    {
        $sql = "UPDATE Kart SET nom = :nom,
        vitesse = :vitesse,
        acceleration = :acceleration,
        maniabilite = :maniabilite,
        imageUrl = :imageUrl
        WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'id' => $kart->getId(),
            'nom' => $kart->getNom(),
            'vitesse' => $kart->getVitesse(),
            'acceleration' => $kart->getAcceleration(),
            'maniabilite' => $kart->getManiabilite(),
            'imageUrl' => $kart->getImageUrl()

        ]);
    }

    public function deleteKart(Kart $kart)
    {
        $sql = "DELETE FROM Kart WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'id' => $kart->getId()
        ]);
    }

    public static function readAll()
    {
        self::$lesKarts = self::chargerKarts();
        return self::$lesKarts;
    }

    public static function getKartById($idKart)
    {
        self::$lesKarts = self::chargerKarts();
        $unKart = null;
        foreach(self::$lesKarts as $object)
        {
            if($object->getId() == $idKart)
            {
                $unKart = $object;
            }
        }
        return $unKart;
    }

    public function findById($idKart)
    {
        $sql = "SELECT * FROM Kart WHERE id = :id";
        $stmt = $this->login->prepare($sql);
        $stmt->execute([
            'id' => $idKart
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$row)
        {
            return null;
        }

        $kart = new Kart($row['nom'], $row['vitesse'],
            $row['acceleration'], $row['maniabilite'],
            $row['specifique'], $row['imageUrl']);
        
        $kart->setId($row['id']);

        return $kart;
    }

    private static function chargerKarts()
    {
        $result = new ArrayObject();

        $sql = "SELECT * FROM Kart ORDER BY 1";
        try
        {
            $cursor = Connexion::getInstance()->query($sql);

            while($row = $cursor->fetch(PDO::FETCH_ASSOC))
            {
                $unKart = new Kart($row['nom'], $row['vitesse'],
                    $row['acceleration'], $row['maniabilite'],
                    $row['specifique'], $row['imageUrl']);
                $unKart->setId($row['id']);
                $result->append($unKart);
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