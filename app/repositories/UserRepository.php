<?php

class UserRepository
{
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
  }

  /**
   * Vérifier si une adresse email existe déjà.
   */
  public function emailExists(string $email): bool
  {
    $sql = "SELECT 1 FROM utilisateur WHERE email = :email LIMIT 1";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
      'email' => $email
    ]);

    return (bool) $stmt->fetchColumn();
  }

  /**
   * Vérifier si un autre utilisateur utilise déjà cette adresse email.
   */
  public function emailExistsForAnotherUser(
    string $email,
    int $idUtilisateur
  ): bool {

    $sql = "
        SELECT 1
        FROM utilisateur
        WHERE email = :email
        AND id != :id
        LIMIT 1
    ";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
      'email' => $email,
      'id' => $idUtilisateur
    ]);

    return (bool) $stmt->fetchColumn();
  }

  /**
   * Rechercher un utilisateur par son adresse email.
   */
  public function findByEmail(string $email): array|false
  {
    $sql = "
            SELECT
                u.id,
                u.email,
                u.mdp,
                u.id_role,
                r.libelle AS role,
                ui.nom,
                ui.prenom,
                ui.adresse
            FROM utilisateur u
            INNER JOIN utilisateur_info ui
                ON u.id_utilisateur_info = ui.id
            INNER JOIN role r
                ON u.id_role = r.id
            WHERE u.email = :email
            LIMIT 1
        ";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
      'email' => $email
    ]);

    return $stmt->fetch();
  }

  /**
   * Rechercher un utilisateur par son identifiant.
   */
  public function findById(int $id): array|false
  {
    $sql = "
            SELECT
                u.id,
                u.email,
                u.id_role,
                r.libelle AS role,
                ui.nom,
                ui.prenom,
                ui.adresse
            FROM utilisateur u
            INNER JOIN utilisateur_info ui
                ON u.id_utilisateur_info = ui.id
            INNER JOIN role r
                ON u.id_role = r.id
            WHERE u.id = :id
        ";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
      'id' => $id
    ]);

    return $stmt->fetch();
  }

  /**
   * Récupérer tous les utilisateurs.
   */
  public function findAll(): array
  {
    $sql = "
            SELECT
                u.id,
                u.email,
                u.id_role,
                r.libelle AS role,
                ui.nom,
                ui.prenom,
                ui.adresse
            FROM utilisateur u
            INNER JOIN utilisateur_info ui
                ON u.id_utilisateur_info = ui.id
            INNER JOIN role r
                ON u.id_role = r.id
            ORDER BY u.id DESC
        ";

    return $this->pdo->query($sql)->fetchAll();
  }

  /**
   * Créer un utilisateur et ses informations personnelles.
   */
  public function create(
    string $nom,
    string $prenom,
    string $email,
    string $hash,
    ?string $adresse,
    int $idRole
  ): int {
    try {
      $this->pdo->beginTransaction();

      // Insérer les informations personnelles
      $sqlInfo = "
                INSERT INTO utilisateur_info (nom, prenom, adresse)
                VALUES (:nom, :prenom, :adresse)
            ";

      $stmtInfo = $this->pdo->prepare($sqlInfo);
      $stmtInfo->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'adresse' => $adresse
      ]);

      $idInfo = (int) $this->pdo->lastInsertId();

      // Insérer le compte utilisateur
      $sqlUser = "
                INSERT INTO utilisateur (email, mdp, id_role, id_utilisateur_info)
                VALUES (:email, :mdp, :id_role, :id_info)
            ";

      $stmtUser = $this->pdo->prepare($sqlUser);
      $stmtUser->execute([
        'email' => $email,
        'mdp' => $hash,
        'id_role' => $idRole,
        'id_info' => $idInfo
      ]);

      $idUser = (int) $this->pdo->lastInsertId();

      $this->pdo->commit();

      return $idUser;
    } catch (PDOException $e) {
      if ($this->pdo->inTransaction()) {
        $this->pdo->rollBack();
      }

      throw $e;
    }
  }

  /**
   * Modifier les informations d'un utilisateur.
   */
  public function update(
    int $id,
    string $nom,
    string $prenom,
    string $email,
    ?string $adresse
  ): bool {
    try {
      $this->pdo->beginTransaction();

      $sqlInfo = "
                UPDATE utilisateur_info
                SET nom = :nom,
                    prenom = :prenom,
                    adresse = :adresse
                WHERE id = (
                    SELECT id_utilisateur_info
                    FROM utilisateur
                    WHERE id = :id
                )
            ";

      $stmtInfo = $this->pdo->prepare($sqlInfo);
      $stmtInfo->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'adresse' => $adresse,
        'id' => $id
      ]);

      $sqlUser = "
                UPDATE utilisateur
                SET email = :email
                WHERE id = :id
            ";

      $stmtUser = $this->pdo->prepare($sqlUser);
      $stmtUser->execute([
        'email' => $email,
        'id' => $id
      ]);

      $this->pdo->commit();

      return true;
    } catch (PDOException $e) {
      if ($this->pdo->inTransaction()) {
        $this->pdo->rollBack();
      }

      throw $e;
    }
  }

  /**
   * Supprimer un utilisateur.
   */
  public function delete(int $id): bool
  {
    $sql = "DELETE FROM utilisateur WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
      'id' => $id
    ]);

    return $stmt->rowCount() > 0;
  }

  /**
   * Rechercher l'identifiant d'un rôle à partir de son libellé.
   */
  public function findRoleIdByLabel(string $libelle): int|false
  {
    $sql = "
        SELECT id
        FROM role
        WHERE libelle = :libelle
        LIMIT 1
    ";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
      'libelle' => $libelle
    ]);

    $result = $stmt->fetchColumn();

    return $result !== false ? (int) $result : false;
  }
}
