<?php

declare(strict_types=1);

class SQLiteDatabase extends PDO
{
    public function __construct()
    {
        // Chemin vers la base SQLite
        $databasePath = dirname(__DIR__, 2) . '/database/clinique.db';

        // Initialiser PDO
        parent::__construct('sqlite:' . $databasePath);

        // Configurer PDO
        $this->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // Activer les clés étrangères
        $this->exec('PRAGMA foreign_keys = ON');
    }
}