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

        // Initialiser les erreurs
        $errors = [
            'nom' => '',
            'prenom' => '',
            'email' => '',
            'adresse' => '',
            'password' => '',
            'confirm_password' => ''
        ];

        // Récupérer et nettoyer les données
        $values = [
            'nom' => trim((string) ($input['nom'] ?? '')),
            'prenom' => trim((string) ($input['prenom'] ?? '')),
            'email' => trim((string) ($input['email'] ?? '')),
            'adresse' => trim((string) ($input['adresse'] ?? ''))
        ];

        $password = (string) ($input['password'] ?? '');
        $confirmPassword = (string) ($input['confirm_password'] ?? '');

        // Validation du nom
        if (mb_strlen($values['nom']) < 2) {
            $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";
        }

        // Validation du prénom
        if (mb_strlen($values['prenom']) < 2) {
            $errors['prenom'] = "Le prénom doit contenir au moins 2 caractères.";
        }

        // Validation de l'email
        if ($values['email'] === '') {
            $errors['email'] = "L'adresse email est obligatoire.";
        } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "L'adresse email n'est pas valide.";
        }

        // Vérifier si l'email existe déjà
        if (
            $repo !== null &&
            $errors['email'] === '' &&
            $repo->emailExists($values['email'])
        ) {
            $errors['email'] = "Cette adresse email est déjà utilisée.";
        }

        // Validation du mot de passe
        if (strlen($password) < 8) {
            $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";
        }

        // Validation de la confirmation
        if ($confirmPassword === '') {
            $errors['confirm_password'] = "Veuillez confirmer votre mot de passe.";
        } elseif ($password !== $confirmPassword) {
            $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
        }

        // Vérifier si des erreurs existent
        $ok = true;

        foreach ($errors as $message) {
            if ($message !== '') {
                $ok = false;
                break;
            }
        }

        return [
            'ok' => $ok,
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

        // Initialiser les erreurs
        $errors = [
            'nom' => '',
            'prenom' => '',
            'email' => '',
            'adresse' => ''
        ];

        // Récupérer et nettoyer les données
        $values = [
            'nom' => trim((string) ($input['nom'] ?? '')),
            'prenom' => trim((string) ($input['prenom'] ?? '')),
            'email' => trim((string) ($input['email'] ?? '')),
            'adresse' => trim((string) ($input['adresse'] ?? ''))
        ];

        // Validation du nom
        if (mb_strlen($values['nom']) < 2) {
            $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";
        }

        // Validation du prénom
        if (mb_strlen($values['prenom']) < 2) {
            $errors['prenom'] = "Le prénom doit contenir au moins 2 caractères.";
        }

        // Validation de l'email
        if ($values['email'] === '') {
            $errors['email'] = "L'adresse email est obligatoire.";
        } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "L'adresse email n'est pas valide.";
        } elseif ($repo->emailExistsForAnotherUser($values['email'], $idUtilisateur)) {
            $errors['email'] = "Cette adresse email est déjà utilisée.";
        }

        // Vérifier si des erreurs existent
        $ok = true;

        foreach ($errors as $message) {
            if ($message !== '') {
                $ok = false;
                break;
            }
        }

        return [
            'ok' => $ok,
            'errors' => $errors,
            'values' => $values
        ];
    }
}
