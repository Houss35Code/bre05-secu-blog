<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */

class AuthController extends AbstractController
{
    private UserManager $userManager;
    private CSRFTokenManager $csrfManager;

    public function __construct()
    {
        $this->userManager = new UserManager();
        $this->csrfManager = new CSRFTokenManager();
    }

    public function login(): void
    {
        $csrfToken = $this->csrfManager->generateCSRFToken();
        $this->render("login", ['csrfToken' => $csrfToken, 'errors' => []]);
    }

    public function checkLogin(): void
    {
        $errors = [];

        if (!isset($_POST['csrf-token']) || !$this->csrfManager->validateCSRFToken($_POST['csrf-token'])) {
            $errors[] = "Requête invalide (CSRF).";
            $csrfToken = $this->csrfManager->generateCSRFToken();
            $this->render("login", ['csrfToken' => $csrfToken, 'errors' => $errors]);
            return;
        }

        $email    = htmlspecialchars(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $errors[] = "Tous les champs sont obligatoires.";
        }

        if (empty($errors)) {
            $user = $this->userManager->findByEmail($email);

            if ($user === null || !password_verify($password, $user->getPassword())) {
                $errors[] = "Email ou mot de passe incorrect.";
            } else {
                $_SESSION['user'] = [
                    'id'       => $user->getId(),
                    'username' => $user->getUsername(),
                    'email'    => $user->getEmail(),
                    'role'     => $user->getRole(),
                ];
                $this->redirect("index.php");
                return;
            }
        }

        $csrfToken = $this->csrfManager->generateCSRFToken();
        $this->render("login", ['csrfToken' => $csrfToken, 'errors' => $errors]);
    }

    public function register(): void
    {
        $csrfToken = $this->csrfManager->generateCSRFToken();
        $this->render("register", ['csrfToken' => $csrfToken, 'errors' => []]);
    }

    public function checkRegister(): void
    {
        $errors = [];

        if (!isset($_POST['csrf-token']) || !$this->csrfManager->validateCSRFToken($_POST['csrf-token'])) {
            $errors[] = "Requête invalide (CSRF).";
            $csrfToken = $this->csrfManager->generateCSRFToken();
            $this->render("register", ['csrfToken' => $csrfToken, 'errors' => $errors]);
            return;
        }

        $username        = htmlspecialchars(trim($_POST['username'] ?? ''));
        $email           = htmlspecialchars(trim($_POST['email'] ?? ''));
        $password        = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm-password'] ?? '';

        if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
            $errors[] = "Tous les champs sont obligatoires.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'adresse email n'est pas valide.";
        }

        $passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
        if (!preg_match($passwordPattern, $password)) {
            $errors[] = "Le mot de passe doit contenir au minimum 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
        }

        if ($password !== $confirmPassword) {
            $errors[] = "Les mots de passe ne correspondent pas.";
        }

        if (empty($errors) && $this->userManager->findByEmail($email) !== null) {
            $errors[] = "Cet email est déjà utilisé.";
        }

        if (empty($errors)) {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            // --- AJUSTEMENT ICI ---
            // On envoie 'null' en premier argument car l'ID sera généré par la DB
            $user = new User(null, $username, $email, $hashedPassword, 'USER');
            
            // Le Manager fait l'INSERT et remplace le 'null' par le vrai ID
            $this->userManager->create($user);

            $_SESSION['user'] = [
                'id'       => $user->getId(),
                'username' => $user->getUsername(),
                'email'    => $user->getEmail(),
                'role'     => $user->getRole(),
            ];

            $this->redirect("index.php");
            return;
        }

        $csrfToken = $this->csrfManager->generateCSRFToken();
        $this->render("register", ['csrfToken' => $csrfToken, 'errors' => $errors]);
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect("index.php");
    }
}