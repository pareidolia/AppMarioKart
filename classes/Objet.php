<?php

enum Rarete: string
{
    case COMMUN = 'commun';
    case RARE = 'rare';
    case EPIQUE = 'épique';
}

class Objet implements JsonSerializable
{
    private ?int $id = null;
    private string $nom;
    private string $effet;
    private string $rarete;
    private string $imageUrl;

    public function __construct(string $nom, string $effet, string $rarete, string $imageUrl)
    {
        $this->nom = $nom;
        $this->effet = $effet;
        $this->rarete = $rarete;
        $this->imageUrl = $imageUrl;
    }

    public function jsonSerialize(): mixed
    {
        return[
            "id" => $this->id,
            "nom" => $this->nom,
            "effet" => $this->effet,
            "rarete" => $this->rarete,
            "imageUrl" => $this->imageUrl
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

    public function getEffet(): string
    {
        return $this->effet;
    }

    public function getRarete(): string
    {
        return $this->rarete;
    }

    public function getImageUrl(): string
    {
        return $this->imageUrl;
    }

    public function setId($id): void
    {
        $this->id = $id;
    }

}