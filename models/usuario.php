<?php
class Usuario
{
    public static function buscarPorEmail(string $email): ?array
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare('SELECT usuario_id, nome, email, senha, tipo FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public static function buscarPorId(int $id): ?array
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare('SELECT usuario_id, nome, email, tipo FROM usuarios WHERE usuario_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    // Ex.: Usuario::listarPorTipo(['funcionario', 'patrocinador'])
    public static function listarPorTipo(array $tipos): array
    {
        $marcas = implode(',', array_fill(0, count($tipos), '?'));
        $pdo    = conectar();
        $stmt   = $pdo->prepare("SELECT usuario_id, nome, tipo FROM usuarios WHERE tipo IN ($marcas) ORDER BY nome");
        $stmt->execute($tipos);
        return $stmt->fetchAll();
    }

    public static function listarTodos(): array
    {
        $pdo = conectar();
        return $pdo->query('SELECT usuario_id, nome, email, tipo FROM usuarios ORDER BY tipo, nome')->fetchAll();
    }

    public static function emailExiste(string $email): bool
    {
        return self::buscarPorEmail($email) !== null;
    }

    // $senhaHash já deve vir de password_hash().
    public static function criar(string $nome, string $email, string $senhaHash, string $tipo): void
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nome, $email, $senhaHash, $tipo]);
    }

    public static function atualizar(int $id, string $nome, string $email, ?string $senhaHash, string $tipo): void
    {
        $pdo = conectar();
        if ($senhaHash === null) {
            $stmt = $pdo->prepare('UPDATE usuarios SET nome = ?, email = ?, tipo = ? WHERE usuario_id = ?');
            $stmt->execute([$nome, $email, $tipo, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE usuarios SET nome = ?, email = ?, senha = ?, tipo = ? WHERE usuario_id = ?');
            $stmt->execute([$nome, $email, $senhaHash, $tipo, $id]);
        }
    }

    public static function deletar(int $id): void
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare('DELETE FROM usuarios WHERE usuario_id = ?');
        $stmt->execute([$id]);
    }
}
