<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */


class CategoryManager extends AbstractManager
{
    private function hydrate(array $row): Category
    {
        return new Category($row['id'], $row['title'], $row['description']);
    }

    /**
     * Retourne toutes les catégories.
     * @return Category[]
     */
    public function findAll(): array
    {
        $query = $this->db->prepare("SELECT * FROM categories ORDER BY title ASC");
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_ASSOC);

        $categories = [];
        foreach ($results as $row) {
            $categories[] = $this->hydrate($row);
        }
        return $categories;
    }

    /**
     * Retourne la catégorie avec l'id donné, null si inexistante.
     */
    public function findOne(int $id): ?Category
    {
        $query = $this->db->prepare("SELECT * FROM categories WHERE id = :id");
        $query->execute(['id' => $id]);
        $row = $query->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }
        return $this->hydrate($row);
    }

    /**
     * Retourne les catégories liées à un post donné.
     * @return Category[]
     */
    public function findByPost(int $postId): array
    {
        $query = $this->db->prepare("
            SELECT c.id, c.title, c.description
            FROM categories c
            INNER JOIN posts_categories pc ON pc.category_id = c.id
            WHERE pc.post_id = :post_id
        ");
        $query->execute(['post_id' => $postId]);
        $results = $query->fetchAll(PDO::FETCH_ASSOC);

        $categories = [];
        foreach ($results as $row) {
            $categories[] = $this->hydrate($row);
        }
        return $categories;
    }
}
