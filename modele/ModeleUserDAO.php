<?php
global $racine;

include_once "$racine/classes/User.php";
require_once "$racine/bdd/Connexion.php";

class ModeleUserDAO
{
    private static $users;
    private PDO $login;

    public function __construct(PDO $login)
    {
        $this->login = $login;
    }

    public function getByLogin($login)
    {
        $sql = "SELECT * FROM Utilisateur WHERE login = :login";
        $stmt = $this->login->prepare($sql);
        $stmt->execute(['login' => $login]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row)
        {
            return new User($row['login'], $row['mdp']);
        }
        else
        {
            return null;
        }

    }

    public function addUser(User $user): bool
    {
        $sql = "INSERT INTO Utilisateur(login, mdp) VALUES(:login, :mdp)";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'login' => $user->getLogin(),
            'mdp' => password_hash($user->getPassword(), PASSWORD_BCRYPT)
        ]);
    }

    public function editUser(User $user): bool
    {
        $sql = "UPDATE Utilisateur SET mdp = :mdp WHERE login = :login";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'login' => $user->getLogin(),
            'mdp' => password_hash($user->getPassword(), PASSWORD_BCRYPT)
        ]);
    }

    public function deleteUser(User $user): bool
    {
        $sql ="DELETE FROM Utilisateur WHERE login = :login";
        $stmt = $this->login->prepare($sql);
        return $stmt->execute([
            'login' => $user->getLogin()
        ]);
    }

    public static function getUserById($idUser)
    {
        self::$users = self::chargerUsers();
        $unUser = null;
        foreach(self::$users as $object)
        {
            if($object->getId() == $idUser)
            {
                $unUser = $object;
            }
        }
        return $unUser;
    }

    private static function chargerUsers()
    {
        $result = new ArrayObject();

        $sql = "SELECT * FROM Utilisateur ORDER BY 1";
        try
        {
            $cursor = Connexion::getInstance()->query($sql);

            while($row = $cursor->fetch(PDO::FETCH_ASSOC))
            {
                $unUser = new User($row['login'], $row['mdp']);

                $unUser->setId($row['id']);
                $result->append($unUser);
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
