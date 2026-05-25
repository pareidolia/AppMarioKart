<?php

enum CategoriePoids: string
{
    case LEGER = 'léger';
    case NORMAL = 'normal';
    case LOURD = 'lourd';
}

class Personnage implements JsonSerializable
{
    private ?int $id = null;
    private string $nom;
    private string $categoriePoids;
    private float $vitesse;
    private float $acceleration;
    private float $maniabilite;
    private string $imageUrl;

    public function __construct(string $nom, string $categoriePoids, float $speed, float $accel, float $maniabilite, string $imageUrl)
    {
        
        $this->nom = $nom;
        $this->categoriePoids = $categoriePoids;
        $this->vitesse = $speed;
        $this->acceleration = $accel;
        $this->maniabilite = $maniabilite;
        $this->imageUrl = $imageUrl;
    }
    
    public function jsonSerialize(): mixed
    {
        return [
            "id" => $this->id,
            "nom" => $this->nom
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

    public function getCategoriePoids(): string
    {
        return $this->categoriePoids;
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

    public function getImageUrl(): string
    {
        return $this->imageUrl;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}