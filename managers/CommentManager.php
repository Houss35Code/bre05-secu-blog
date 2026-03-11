<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */

class CommentManager extends AbstractManager
{
    private function hydrate(array $row): Comment
    {
        return new Comment(
            (int) $row['id'],
            $row['content'],
            (int) $row['user_id'],
            (int) $row['post_id']
        );
    }

    public function findByPost(int $postId): array
    {
        // On récupère les colonnes existantes uniquement
        $query = $this->db->prepare("SELECT * FROM comments WHERE post_id = :post_id");
        $query->execute(['post_id' => $postId]);
        $rows = $query->fetchAll(PDO::FETCH_ASSOC);

        $userManager = new UserManager();
        $comments = [];

        foreach ($rows as $row) {
            $comment = $this->hydrate($row);
            
            // On récupère l'objet User pour chaque commentaire
            $user = $userManager->findOne($comment->getUserId());
            $comment->setUser($user);
            
            $comments[] = $comment;
        }
        return $comments;
    }

    public function create(Comment $comment): void
    {
        $query = $this->db->prepare("
            INSERT INTO comments (content, user_id, post_id)
            VALUES (:content, :user_id, :post_id)
        ");

        $query->execute([
            'content' => $comment->getContent(),
            'user_id' => $comment->getUserId(),
            'post_id' => $comment->getPostId()
        ]);

        $comment->setId((int) $this->db->lastInsertId());
    }
}