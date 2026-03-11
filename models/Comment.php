<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */

class Comment
{
    // Propriété pour stocker l'objet User complet
    private ?User $user = null;

    public function __construct(
        private ?int $id,
        private string $content,
        private int $userId,
        private int $postId
    ) {
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getContent(): string { return $this->content; }
    public function setContent(string $content): void { $this->content = $content; }

    public function getUserId(): int { return $this->userId; }
    public function setUserId(int $userId): void { $this->userId = $userId; }

    public function getPostId(): int { return $this->postId; }
    public function setPostId(int $postId): void { $this->postId = $postId; }

    // Méthodes pour l'objet User (Auteur)
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): void { $this->user = $user; }
}