<?php

require_once __DIR__ . '/config/database.php';

// Enregistrer la connexion dans Flight
Flight::register('db', SQLiteDatabase::class);

Flight::set('flight.views.path', __DIR__ . '/views');

require_once __DIR__ . '/routes.php';