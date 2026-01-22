<?php
class UserRepository extends Db
{
    public static function request($query, $params = null)
    {
        $query = self::connect()->prepare($query);
        $query->execute($params);
        self::disconnect();
        return $query;
    }

    public static function getUsers()
    {
        return self::request("SELECT * FROM users")->fetchAll();
    }

    public static function getUserById($id)
    {
        return self::request("SELECT * FROM users WHERE id=:id", [":id" => $id])->fetchAll();
    }

    public static function deleteUser($id)
    {
        return self::request("DELETE FROM users WHERE id=:id", [":id" => $id]);
    }

    // check si username deja utilisé
    public static function getUserByUsername($username)
    {
        return self::request("SELECT * FROM users WHERE username=:username", [":username" => $username])->fetchAll();
    }

    // check connexion
    public static function getUserByUsername_Password($username, $password)
    {
        return self::request("SELECT * FROM users WHERE username=:username and password=:password", [":username" => $username, ":password" => $password])->fetchAll();
    }

    // check si mail deja utilisé
    public static function getUserbyMail($mail)
    {
        return self::request("SELECT * FROM users WHERE mail=:mail", [":mail" => $mail])->fetchAll();
    }

    public static function addUser($username, $password, $firstname, $lastname, $mail)
    {
        return self::request("insert into users (username, password, firstname, lastname, mail) values (:username, :password, :firstname, :lastname, :mail)", [":username" => $username, ":password" => $password, ":firstname" => $firstname, ":lastname" => $lastname, ":mail" => $mail]);
    }

}
