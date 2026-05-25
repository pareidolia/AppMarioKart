<?php
global $racine;

include_once "$racine/classes/Kart.php";
require_once "$racine/bdd/Connexion.php";
require_once "$racine/modele/ModelePersonnageDAO.php";
require_once "$racine/modele/ModeleKartDAO.php";

class ModelePersonnageKartDAO
{
    private PDO $login;

    public function __construct(PDO $login)
    {
        $this->login = $login;
    }

    public function addPersonnageKart(Personnage $personnage, Kart $kart)
    {
        $sql = "INSERT INTO Personnage_Kart(idPersonnage, idKart) VALUES (:idPersonnage, :idKart)";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'idPersonnage' => $personnage->getId(),
            'idKart' => $kart->getId()
        ]);
    }

    public function deletePersonnageKartByKart(Kart $kart)
    {
        $sql = "DELETE FROM Personnage_Kart WHERE idKart = :idKart";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'idKart' => $kart->getId()
        ]);
    }
    
    public function getPersonnagesByKart(Kart $kart)
    {
        $result = new ArrayObject();

        try
        {
            $sql = " SELECT personnage.*
            FROM personnage_kart
            JOIN personnage ON personnage_kart.idPersonnage = personnage.id
            WHERE personnage_kart.idKart = :idKart";
            $stmt = $this->login->prepare($sql);
            $stmt->execute([
                'idKart' => $kart->getId()
            ]);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
            {
                $personnage = new Personnage($row['nom'], $row['categoriePoids'], $row['vitesse'], $row['acceleration'],
                    $row['maniabilite'], $row['imageUrl']);

                $personnage->setId($row['id']);
                $result->append($personnage);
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