<?php

class DBConnect
{

    private ?\PDO $pdo = null;

    private const HOST = '127.0.0.1';
    private const PORT = 3306;
    private const DB_NAME = 'gestion-de-contacts';


    public function connection(): void
    {
        try {

            $this->pdo = new \PDO(
                sprintf("mysql:host=%s;port=%d;dbname=%s;charset=utf8", self::HOST, self::PORT, self::DB_NAME),
                'root',
                ''
            );

            $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        } catch (\Exception $e) {
            die('Erreur de connexion : ' . $e->getMessage());
        }
    }

    public function getPDO(): ?\PDO
    {
        return $this->pdo;
    }
}
