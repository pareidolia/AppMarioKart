<?php

class Connexion
{
    private static $connexion;
    
    private function __construct()
    {
        self::$connexion = null;
    }

    public static function getInstance()
    {
        if(!self::$connexion)
        {
            try
            {
                $server = 'mysql:host=localhost;';
                $database = 'dbname=mariokart_mn';
                $user = 'root';
                $password = '';

                self::$connexion = new PDO($server.$database, $user, $password);
                self::$connexion->query("SET CHARACTER SET utf8");

            }
            catch (PDOException $error)
            {
                throw new Exception("Erreur à la connexion à la base de données." . $error->getMessage());
            }
        }
        
        return self::$connexion;
        
    }

    public function __destruct()
    {
        self::$connexion = null;
    }
}