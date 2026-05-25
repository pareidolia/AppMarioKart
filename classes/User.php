<?php

class User implements JsonSerializable
{
    private ?int $id = null;
    private string $login;
    private string $password;

    public function __construct(string $login, string $password)
    {
        $this->login = $login;
        $this->password = $password;
    }

    public function jsonSerialize(): mixed
    {
        return [
            "login" => $this->login
        ];
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;    
    }
    
    public function setId(int $id): void
    {
        $this->id = $id;
    }
}