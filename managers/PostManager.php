<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */

class PostManager extends AbstractManager
{
    private function hydrate(array $row): Post
    {
        // 1. On récupère l'ID (alias post_id ou id classique)
        $id = isset($row['post_id']) ? (int)$row['post_id'] : (int)$row['id'];

        // 2. On crée l'objet User (Auteur)
        $author = new User(
            $row['user_id'],
            $row['username'],
            $row['email'],
            $row['password'],
            $row['role'],
            $row['user_created_at']
        );

        // 3. On crée la date
        $date = new DateTime($row['created_at']);

        // 4. Instanciation (Ordre : ID, Title, Excerpt, Content, Author, Date)
        // C'est cet ordre précis qui évite les mélanges et les chiffres en trop
        return new Post(
            $id,             // #1 ?int id
            $row['title'],   // #2 string title
            $row['excerpt'], // #3 string excerpt
            $row['content'], // #4 string content
            $author,         // #5 User author
            $date            // #6 DateTime createdAt
        );
    }

    public function findLatest(): array
    {
        $query = $this->db->prepare("
            SELECT p.*, p.id AS post_id, 
                   u.id AS user_id, u.username, u.email, u.password, u.role, u.created_at AS user_created_at
            FROM posts p
            INNER JOIN users u ON u.id = p.author
            ORDER BY p.created_at DESC
            LIMIT 4
        ");
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_ASSOC);

        $cm = new CategoryManager();
        $posts = [];
        foreach ($results as $row) {
            $post = $this->hydrate($row);
            // On récupère les catégories via l'ID bien rangé
            $post->setCategories($cm->findByPost($post->getId()));
            $posts[] = $post;
        }
        return $posts;
    }

    public function findOne(int $id): ?Post
    {
        $query = $this->db->prepare("
            SELECT p.*, p.id AS post_id,
                   u.id AS user_id, u.username, u.email, u.password, u.role, u.created_at AS user_created_at
            FROM posts p
            INNER JOIN users u ON u.id = p.author
            WHERE p.id = :id
        ");
        $query->execute(['id' => $id]);
        $row = $query->fetch(PDO::FETCH_ASSOC);

        if (!$row) return null;

        $post = $this->hydrate($row);
        $cm = new CategoryManager();
        $post->setCategories($cm->findByPost($post->getId()));
        return $post;
    }

    public function findByCategory(int $categoryId): array
    {
        $query = $this->db->prepare("
            SELECT p.*, p.id AS post_id,
                   u.id AS user_id, u.username, u.email, u.password, u.role, u.created_at AS user_created_at
            FROM posts p
            INNER JOIN users u ON u.id = p.author
            INNER JOIN posts_categories pc ON pc.post_id = p.id
            WHERE pc.category_id = :category_id
            ORDER BY p.created_at DESC
        ");
        $query->execute(['category_id' => $categoryId]);
        $results = $query->fetchAll(PDO::FETCH_ASSOC);

        $cm = new CategoryManager();
        $posts = [];
        foreach ($results as $row) {
            $post = $this->hydrate($row);
            $post->setCategories($cm->findByPost($post->getId()));
            $posts[] = $post;
        }
        return $posts;
    }
}