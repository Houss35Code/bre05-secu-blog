<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */

class UserManager extends AbstractManager
{
    /**
     * Crée un objet User à partir d'une ligne de la base de données.
     * L'ordre des arguments doit correspondre au constructeur de User.php
     */
    private function hydrate(array $row): User
    {
        return new User(
            (int) $row['id'],       // 1er argument : ID
            $row['username'],       // 2ème : Username
            $row['email'],          // 3ème : Email
            $row['password'],       // 4ème : Password
            $row['role']            // 5ème : Role
        );
    }

    /**
     * Retourne le user avec l'email donné, null si inexistant.
     */
    public function findByEmail(string $email): ?User
    {
        $query = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $query->execute(['email' => $email]);
        $row = $query->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }
        return $this->hydrate($row);
    }

    /**
     * Retourne le user avec l'id donné, null si inexistant.
     */
    public function findOne(int $id): ?User
    {
        $query = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $query->execute(['id' => $id]);
        $row = $query->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }
        return $this->hydrate($row);
    }

    /**
     * Insère un utilisateur en base de données.
     */
    public function create(User $user): void
    {
        $query = $this->db->prepare("
            INSERT INTO users (username, email, password, role, created_at)
            VALUES (:username, :email, :password, :role, NOW())
        ");
        
        $query->execute([
            'username' => $user->getUsername(),
            'email'    => $user->getEmail(),
            'password' => $user->getPassword(),
            'role'     => $user->getRole(),
        ]);

        // On récupère l'ID auto-généré
        $id = $this->db->lastInsertId();
        
        // On met à jour l'objet User pour que AuthController puisse l'utiliser
        $user->setId((int) $id);
    }
}