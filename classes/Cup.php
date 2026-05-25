<?php

class Cup implements JsonSerializable
{
    private ?int $id = null;
    private string $nom;
    private ArrayObject $circuits;
    private string $imageUrl;

    public function __construct(string $nom, string $imageUrl)
    {
        $this->nom = $nom;
        $this->imageUrl = $imageUrl;
        $this->circuits = new ArrayObject();
    }

    public function jsonSerialize(): mixed
    {
        return[
            "id" => $this->id,
            "nom" => $this->nom,
            "imageUrl" => $this->imageUrl,
            "circuits" => $this->circuits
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

    public function getImageUrl(): string
    {
        return $this->imageUrl;
    }

    public function addCircuit(Circuit $circuit): void
    {
        $this->circuits->append($circuit);
    }

    public function getCircuits(): ArrayObject
    {
        return $this->circuits;
    }

    public function setId($id): void
    {
        $this->id = $id;
    }
}