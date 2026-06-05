<?php

namespace App\Framework;

use PDO;
use App\Config;

class Repository
{
	protected PDO $connection;
	private static ?PDO $sharedConnection = null;

    public function __construct()
    {
        $this->connection = $this->getConnection();
    }

	public function getConnection(): PDO
	{
		$connection = null;

		if (self::$sharedConnection === null)
		{
			try{
				Config::init();
				$connectionString = 'mysql:host=' . Config::$DB_SERVER_NAME . ';dbname=' . Config::$DB_NAME . ';charset=utf8mb4';

				self::$sharedConnection = new \PDO($connectionString, Config::$DB_USER, Config::$DB_PASSWORD);

				self::$sharedConnection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
			} catch (\PDOException $e) {
				die("Database connection failed: " . $e->getMessage());
			}
		}

		return self::$sharedConnection;
	}
}