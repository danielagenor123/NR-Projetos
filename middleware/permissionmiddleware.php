<?php
class PermissionMiddleware
{
    public static function negar(): void
    {
        http_response_code(403);
        echo '403 - Você não tem permissão para acessar isso.';
        exit;
    }

    
    public static function exigirTipo(array $tipos): void
    {
        $usuario = AuthMiddleware::usuarioLogado();
        if ($usuario === null || !in_array($usuario['tipo'], $tipos, true)) {
            self::negar();
        }
    }

    public static function exigirVer(array $projeto): void
    {
        if (!ProjetoService::podeVer(AuthMiddleware::usuarioLogado(), $projeto)) {
            self::negar();
        }
    }

    public static function exigirEditar(array $projeto): void
    {
        if (!ProjetoService::podeEditar(AuthMiddleware::usuarioLogado(), $projeto)) {
            self::negar();
        }
    }
}
