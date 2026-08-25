<?php
namespace App\Modules\User\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Modules\User\Models\User;

class UserController extends Controller
{
    private const MAX_USERS_LISTED = 1000;
    private const USERS_TITLE = "Usuários do Sistema";
    private const NEW_USER_TITLE = "Novo usuário";
    private const EDIT_USER_TITLE = "Editar usuário";

    private User $userModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->userModel = new User();
    }

    public function index(): void
    {
        try {
            $usuarios = $this->userModel->getAll(self::MAX_USERS_LISTED);

            View::render("User/Views/index", [
                'usuarios' => $usuarios,
                'title' => self::USERS_TITLE
            ]);
        } catch (\Exception $exception) {
            $this->handleError($exception->getMessage(), '/admin/usuarios');
        }
    }

    public function toggleStatus(int $id): void
    {
        try {
            $this->userModel->toggleStatus($id);
            $this->flash("Status do usuário atualizado com sucesso!", 'success');
        } catch (\Exception $exception) {
            $this->flash($exception->getMessage(), 'error');
        }

        header("Location: /admin/usuarios");
        exit;
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processUserCreation();
            return;
        }

        $this->renderCreationForm();
    }

    private function processUserCreation(): void
    {
        try {
            $sanitizedData = $this->sanitizeUserInput($_POST);
            $this->userModel->create($sanitizedData);

            $this->flash("Usuário criado com sucesso!", 'success');
            header("Location: /admin/usuarios");
            exit;
        } catch (\Exception $exception) {
            $_SESSION['old'] = $_POST;
            $this->flash($exception->getMessage(), 'error');
            $this->renderCreationForm();
        }
    }

    private function renderCreationForm(): void
    {
        View::render("User/Views/create", [
            'title' => self::NEW_USER_TITLE,
            'old' => $_SESSION['old'] ?? []
        ]);
    }

    public function edit(int $id): void
    {
        $user = $this->userModel->findById($id);

        if (!$user) {
            $this->handleError("Usuário não encontrado.", '/admin/usuarios');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $this->processUserUpdate($id, $user);
            return;
        }

        $this->renderEditForm($user);
    }

    private function processUserUpdate(int $userId, array $currentUser): void
    {
        $sanitizedData = $this->sanitizeUserInput($_POST);

        try {
            $this->userModel->update($userId, $sanitizedData);

            $this->flash("Usuário atualizado com sucesso!", 'success');
            header("Location: /admin/usuarios");
            exit;
        } catch (\Exception $exception) {
            $this->flash($exception->getMessage(), 'error');

            $userWithSubmittedValues = array_merge($currentUser, [
                'nome' => $sanitizedData['nome'],
                'email' => $sanitizedData['email'],
                'papel' => $sanitizedData['papel'],
                'status' => $sanitizedData['status'],
            ]);

            $this->renderEditForm($userWithSubmittedValues);
        }
    }

    private function renderEditForm(array $user): void
    {
        View::render("User/Views/edit", [
            'usuario' => $user,
            'title' => self::EDIT_USER_TITLE
        ]);
    }

    public function delete(int $id): void
    {
        try {
            $this->userModel->delete($id);
            $this->flash("Usuário removido com sucesso.", 'success');
        } catch (\Exception $exception) {
            $this->flash($exception->getMessage(), 'error');
        }

        header("Location: /admin/usuarios");
        exit;
    }

    public function profile(int $id): void
    {
        try {
            $user = $this->userModel->findById($id);

            if (!$user) {
                throw new \Exception("Usuário não encontrado.");
            }

            View::render("User/Views/profile", [
                "usuario" => $user,
                "title" => "Perfil do Usuário " . $user['nome']
            ]);
        } catch (\Exception $exception) {
            $this->handleError($exception->getMessage(), '/admin/usuarios');
        }
    }

    private function sanitizeUserInput(array $data): array
    {
        return [
            'nome' => $this->sanitizeText($data['nome'] ?? ''),
            'email' => $this->sanitizeEmail($data['email'] ?? ''),
            'senha' => $data['senha'] ?? '',
            'papel' => $this->sanitizeText($data['papel'] ?? 'editor'),
            'status' => $this->sanitizeText($data['status'] ?? 'ativo')
        ];
    }

    private function sanitizeText(string $value): string
    {
        return trim(strip_tags($value));
    }

    private function sanitizeEmail(string $email): string
    {
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        return trim($email);
    }

    private function handleError(string $message, string $redirectUrl): void
    {
        $this->flash($message, 'error');
        header("Location: {$redirectUrl}");
        exit;
    }

    public function __destruct()
    {
        if (isset($_SESSION['old'])) {
            unset($_SESSION['old']);
        }
    }
}