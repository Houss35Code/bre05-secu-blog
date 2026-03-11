<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */

class CSRFTokenManager
{
    /**
     * Génère un token CSRF s'il n'existe pas, le stocke en session et le retourne.
     * S'il existe déjà, retourne le token actuel.
     */
    public function generateCSRFToken(): string
    {
        // On vérifie si un token est déjà présent en session
        if (isset($_SESSION['csrf_token'])) {
            return $_SESSION['csrf_token'];
        }

        // Si aucun token n'existe, on en génère un nouveau
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;

        return $token;
    }

    /**
     * Vérifie que le token soumis correspond au token de session.
     */
    public function validateCSRFToken(string $token): bool
    {
        if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
            return true;
        }
        return false;
    }
}