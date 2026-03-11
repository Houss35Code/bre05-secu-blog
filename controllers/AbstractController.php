<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */

abstract class AbstractController
{
    /**
     * Cette méthode permet d'afficher un template en lui passant des données
     * Elle injecte automatiquement les catégories pour le menu déroulant
     */
    protected function render(string $template, array $data = []): void
    {
        // 1. On récupère les catégories pour qu'elles soient dispos partout (le layout en a besoin)
        $categoryManager = new CategoryManager();
        $categories = $categoryManager->findAll();

        // 2. On fusionne les catégories avec les autres données passées au render
        // Si 'categories' est déjà dans $data, il ne sera pas écrasé
        $data['categories'] = $data['categories'] ?? $categories;

        // 3. On extrait les données pour qu'elles deviennent des variables (ex: $post, $comments)
        extract($data);

        // 4. On appelle le layout qui inclura le template spécifique
        require "templates/layout.phtml";
    }

    /**
     * Méthode utilitaire pour les redirections
     */
    protected function redirect(string $route): void
    {
        header("Location: $route");
        exit;
    }

    /**
     * Vérifie si l'utilisateur est connecté, sinon redirige vers le login
     */
    protected function requireAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect("index.php?route=login");
        }
    }
}