<?php

enum Difficulte: string
{
    case FACILE = 'facile';
    case MOYEN = 'moyen';
    case DIFFICILE = 'difficile';
}

class Circuit implements JsonSerializable
{
    private ?int $id = null;
    private string $nom;
    private string $difficulte;
    private int $longueur;
    private string $imageUrl;
    private int $idCup;

    public function __construct(string $nom, string $difficulte, int $longueur, string $imageUrl)
    {
        $this->nom = $nom;
        $this->difficulte = $difficulte;
        $this->longueur = $longueur;
        $this->imageUrl = $imageUrl;
    }

    public function jsonSerialize(): mixed
    {
        return[
            "id" => $this->id,
            "nom" => $this->nom,
            "difficulte" => $this->difficulte,
            "longueur" => $this->longueur,
            "imageUrl" => $this->imageUrl,
            "idCup" => $this->idCup
        ];
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getDifficulte(): string
    {
        return $this->difficulte;
    }

    public function getLongueur(): int
    {
        return $this->longueur;
    }

    public function getImageUrl(): string
    {
        return $this->imageUrl;
    }

    public function setId($id): void
    {
        $this->id = $id;
    }

    public function getIdCup(): int
    {
        return $this->idCup;
    }

    public function setIdCup($idCup): void
    { 
        $this->idCup = $idCup; 
    }

}