<?php

class Validator
{
    /**
     * Valider les données du formulaire d'inscription.
     */
    public static function validateRegister(
        array $input,
        ?UserRepository $repo = null
    ): array {

        $errors = [
            'nom' => '',
            'prenom' => '',
            'email' => '',
            'adresse' => '',
            'password' => '',
            'confirm_password' => ''
        ];

        $values = [
            'nom' => trim((string) ($input['nom'] ?? '')),
            'prenom' => trim((string) ($input['prenom'] ?? '')),
            'email' => trim((string) ($input['email'] ?? '')),
            'adresse' => trim((string) ($input['adresse'] ?? ''))
        ];

        $password = (string) ($input['password'] ?? '');
        $confirmPassword = (string) ($input['confirm_password'] ?? '');

        if (mb_strlen($values['nom']) < 2) {
            $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";
        }

        if (mb_strlen($values['prenom']) < 2) {
            $errors['prenom'] = "Le prénom doit contenir au moins 2 caractères.";
        }

        if ($values['email'] === '') {
            $errors['email'] = "L'adresse email est obligatoire.";
        } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "L'adresse email n'est pas valide.";
        }

        if (
            $repo !== null &&
            $errors['email'] === '' &&
            $repo->emailExists($values['email'])
        ) {
            $errors['email'] = "Cette adresse email est déjà utilisée.";
        }

        if (strlen($password) < 8) {
            $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";
        }

        if ($confirmPassword === '') {
            $errors['confirm_password'] = "Veuillez confirmer votre mot de passe.";
        } elseif ($password !== $confirmPassword) {
            $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
        }

        return [
            'ok' => self::hasNoErrors($errors),
            'errors' => $errors,
            'values' => $values
        ];
    }

    /**
     * Valider les données du formulaire de modification du profil.
     */
    public static function validateProfile(
        array $input,
        UserRepository $repo,
        int $idUtilisateur
    ): array {

        $errors = [
            'nom' => '',
            'prenom' => '',
            'email' => '',
            'adresse' => ''
        ];

        $values = [
            'nom' => trim((string) ($input['nom'] ?? '')),
            'prenom' => trim((string) ($input['prenom'] ?? '')),
            'email' => trim((string) ($input['email'] ?? '')),
            'adresse' => trim((string) ($input['adresse'] ?? ''))
        ];

        if (mb_strlen($values['nom']) < 2) {
            $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";
        }

        if (mb_strlen($values['prenom']) < 2) {
            $errors['prenom'] = "Le prénom doit contenir au moins 2 caractères.";
        }

        if ($values['email'] === '') {
            $errors['email'] = "L'adresse email est obligatoire.";
        } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "L'adresse email n'est pas valide.";
        } elseif ($repo->emailExistsForAnotherUser($values['email'], $idUtilisateur)) {
            $errors['email'] = "Cette adresse email est déjà utilisée.";
        }

        return [
            'ok' => self::hasNoErrors($errors),
            'errors' => $errors,
            'values' => $values
        ];
    }

    /**
     * Valider les données du formulaire de création d'un client.
     */
    public static function validateClientCreate(
        array $input,
        UserRepository $repo
    ): array {

        return self::validateRegister($input, $repo);
    }

    /**
     * Valider les données du formulaire de modification d'un client.
     */
    public static function validateClientUpdate(
        array $input,
        UserRepository $repo,
        int $idClient
    ): array {

        return self::validateProfile($input, $repo, $idClient);
    }

    /**
     * Vérifier si toutes les validations sont correctes.
     */
    private static function hasNoErrors(array $errors): bool
    {
        foreach ($errors as $message) {
            if ($message !== '') {
                return false;
            }
        }

        return true;
    }
}