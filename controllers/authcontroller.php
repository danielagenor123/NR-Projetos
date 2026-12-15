<?php
class AuthController
{
    public function mostrarLogin(): void
    {
        if (AuthMiddleware::usuarioLogado() !== null) {
            header('Location: /painel');
            exit;
        }
        $erro  = null;
        $email = '';
        require __DIR__ . '/../views/login.php';
    }

    public function login(): void
    {
        AuthMiddleware::verificarToken();

        $email   = trim($_POST['email'] ?? '');
        $senha   = $_POST['senha'] ?? '';
        $usuario = Usuario::buscarPorEmail($email);

        if ($usuario === null || !password_verify($senha, $usuario['senha'])) {
            $erro = 'E-mail ou senha inválidos.';
            require __DIR__ . '/../views/login.php';
            return;
        }

        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'usuario_id' => $usuario['usuario_id'],
            'nome'       => $usuario['nome'],
            'tipo'       => $usuario['tipo'],
        ];

        header('Location: /painel');
        exit;
    }

    public function logout(): void
    {
        AuthMiddleware::verificarToken();

        $_SESSION = [];
        session_destroy();

        header('Location: /login');
        exit;
    }
}
