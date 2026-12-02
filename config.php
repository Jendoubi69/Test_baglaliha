<?php
class config
{
    private $connexion;
    public function __construct()
    {
        $dsn = "mysql:host=localhost;dbname=dbcineclub";
        $username = "root";
        $pw = "";
        try {
            $this->connexion = new PDO($dsn, $username, $pw);
        } catch (PDOException $e) {
            exit("Problème de connexion !!!" . $e->getMessage());
        }
    }
    public function getConnexion()
    {
        return $this->connexion;
    }
}
