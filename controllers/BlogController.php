<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */

class BlogController extends AbstractController
{
    private PostManager $postManager;
    private CategoryManager $categoryManager;
    private CommentManager $commentManager;
    private CSRFTokenManager $csrfManager;

    public function __construct()
    {
        $this->postManager     = new PostManager();
        $this->categoryManager = new CategoryManager();
        $this->commentManager  = new CommentManager();
        $this->csrfManager     = new CSRFTokenManager();
    }

    public function home(): void
    {
        $posts      = $this->postManager->findLatest();
        $categories = $this->categoryManager->findAll();

        $this->render("home", [
            'posts'      => $posts,
            'categories' => $categories,
        ]);
    }

    public function category(string $categoryId): void
    {
        $category = $this->categoryManager->findOne((int) $categoryId);

        if ($category === null) {
            $this->redirect("index.php");
            return;
        }

        $posts      = $this->postManager->findByCategory((int) $categoryId);
        $categories = $this->categoryManager->findAll();

        $this->render("category", [
            'category'   => $category,
            'posts'      => $posts,
            'categories' => $categories,
        ]);
    }

    public function post(string $postId): void
    {
        $post = $this->postManager->findOne((int) $postId);

        if ($post === null) {
            $this->redirect("index.php");
            return;
        }

        // --- CORRECTION LIGNE 62 ---
        // On récupère l'ID du post car le manager attend un 'int'
        $comments = $this->commentManager->findByPost($post->getId());
        
        $categories = $this->categoryManager->findAll();
        $csrfToken  = $this->csrfManager->generateCSRFToken();

        $this->render("post", [
            'post'       => $post,
            'comments'   => $comments,
            'categories' => $categories,
            'csrfToken'  => $csrfToken,
        ]);
    }

    public function checkComment(): void
    {
        $this->requireAuth();

        $postId = (int) ($_POST['post_id'] ?? 0);

        if (!isset($_POST['csrf-token']) || !$this->csrfManager->validateCSRFToken($_POST['csrf-token'])) {
            $this->redirect("index.php?route=post&post_id={$postId}");
            return;
        }

        $post = $this->postManager->findOne($postId);
        if ($post === null) {
            $this->redirect("index.php");
            return;
        }

        $content = htmlspecialchars(trim($_POST['content'] ?? ''));

        if (!empty($content)) {
            $userManager = new UserManager();
            $user = $userManager->findOne((int) $_SESSION['user']['id']);

            if ($user !== null) {
                // On crée l'objet Comment avec les IDs nécessaires
                // Note : Vérifie que ton modèle Comment accepte bien ces paramètres
                $comment = new Comment(null, $content, $user->getId(), $post->getId());
                $this->commentManager->create($comment);
            }
        }

        $this->redirect("index.php?route=post&post_id={$postId}");
    }
}