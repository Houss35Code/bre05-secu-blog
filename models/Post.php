<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */

class Post
{
    private array $categories = [];
    
    // Ajout de ?int $id dans le constructeur pour permettre une hydratation directe
    public function __construct(
        private ?int $id, 
        private string $title,
        private string $excerpt,
        private string $content,
        private User $author,
        private DateTime $createdAt = new DateTime()
    )
    {
        // L'ID est maintenant géré directement par la promotion de propriété
    }
    
    public function getId(): ?int
    {
        return $this->id;
    }
    
    public function setId(?int $id): void
    {
        $this->id = $id;
    }
    
    public function getTitle(): string
    {
        return $this->title;
    }
    
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
    
    public function getExcerpt(): string
    {
        return $this->excerpt;
    }
    
    public function setExcerpt(string $excerpt): void
    {
        $this->excerpt = $excerpt;
    }
    
    public function getContent(): string
    {
        return $this->content;
    }
    
    public function setContent(string $content): void
    {
        $this->content = $content;
    }
    
    public function getAuthor(): User
    {
        return $this->author;
    }
    
    public function setAuthor(User $author): void
    {
        $this->author = $author;
    }
    
    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }
    
    public function setCreatedAt(DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }
    
    public function getCategories(): array
    {
        return $this->categories;
    }
    
    public function setCategories(array $categories): void
    {
        $this->categories = $categories;
    }
}