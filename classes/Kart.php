<?php

class Kart implements JsonSerializable
{
    private ?int $id = null;
    private string $nom;
    private float $vitesse;
    private float $acceleration;
    private float $maniabilite;
    private bool $specifique;
    private ArrayObject $personnages;
    private string $imageUrl;

    public function __construct(string $nom, float $speed, float $accel, float $maniabilite, bool $specifique, string $imageUrl)
    {
        $this->nom = $nom;
        $this->vitesse = $speed;
        $this->acceleration = $accel;
        $this->maniabilite = $maniabilite;
        $this->specifique = $specifique;
        $this->imageUrl = $imageUrl;
        $this->personnages = new ArrayObject();
    }

    public function jsonSerialize(): mixed
    {
        return[
            "id" => $this->id,
            "nom" => $this->nom,
            "vitesse" => $this->vitesse,
            "acceleration" => $this->acceleration,
            "maniabilite" => $this->maniabilite,
            "specifique" => $this->specifique,
            "personnages" => $this->personnages,
            "imageUrl" => $this->imageUrl
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getVitesse(): float
    {
        return $this->vitesse;
    }

    public function getAcceleration(): float
    {
        return $this->acceleration;
    }

    public function getManiabilite(): float
    {
        return $this->maniabilite;
    }

    public function isSpecifique(): bool
    {
        return $this->specifique;
    }

    public function getImageUrl(): string
    {
        return $this->imageUrl;
    }

    public function addPersonnage(Personnage $personnage): void
    {
        $this->personnages->append($personnage);
    }

    public function getPersonnages(): ArrayObject
    {
        return $this->personnages;
    }

    public function setId($id): void
    {
        $this->id = $id;
    }
}