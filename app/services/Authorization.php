<?php

class Authorization
{
    /**
     * Vérifier si un utilisateur est connecté.
     */
    public static function isAuthenticated(): bool
    {
        return isset($_SESSION['user']);
    }

    /**
     * Vérifier si l'utilisateur possède l'un des rôles autorisés.
     */
    public static function hasRole(array $roles): bool
    {
        if (!self::isAuthenticated()) {
            return false;
        }

        $role = $_SESSION['user']['role'];

        return in_array($role, $roles, true);
    }

    /**
     * Vérifier si l'utilisateur est connecté.
     */
    public static function requireAuthentication(): bool
    {
        if (!self::isAuthenticated()) {
            Flight::redirect('/login');
            return false;
        }

        return true;
    }

    /**
     * Vérifier si l'utilisateur possède le rôle requis.
     */
    public static function requireRole(array $roles): bool
    {
        // Vérifier d'abord la connexion
        if (!self::requireAuthentication()) {
            return false;
        }

        // Vérifier les autorisations
        if (!self::hasRole($roles)) {
            Flight::response()->status(403);
            Flight::render('errors/403');
            return false;
        }

        return true;
    }
}
