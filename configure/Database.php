<?php
class Database
{
    private $host = "localhost";
    private $dbname = "employee_management";
    private $username = "root";
    private $password = "012012";

    public function connect()
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname}",
                $this->username,
                $this->password
            );

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;

        } catch (PDOException $e) {
            die(json_encode([
                "status" => false,
                "message" => $e->getMessage()
            ]));
        }
    }
}