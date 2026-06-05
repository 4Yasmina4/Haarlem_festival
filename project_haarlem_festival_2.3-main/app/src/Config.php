<?php

namespace App;

class Config{
	public static string $DB_SERVER_NAME;
    public static string $DB_USER;
    public static string $DB_PASSWORD;
    public static string $DB_NAME;

    public static function init(): void{
        self::$DB_SERVER_NAME = getenv('DB_SERVER_NAME');
        self::$DB_USER = getenv('DB_USER');
        self::$DB_PASSWORD = getenv('DB_PASSWORD');
        self::$DB_NAME = getenv('DB_NAME');
    }
}