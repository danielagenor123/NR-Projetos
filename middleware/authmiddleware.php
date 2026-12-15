<?php
class AuthMiddleware
{
    
    public static function usuarioLogado(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    
    public static function exigirLogin(): void
    {
        if (self::usuarioLogado() === null) {
            header('Location: /login');
            exit;
        }
    }

    
    public static function token(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function verificarToken(): void
    {
        $enviado = $_POST['csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $enviado)) {
            http_response_code(403);
            exit('Requisição inválida.');
        }
    }
}