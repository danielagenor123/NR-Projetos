<?php
class Participante
{
    public static function doProjeto(int $projetoId): array
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare(
            'SELECT pa.usuario_id, pa.funcao, u.nome, u.tipo
             FROM participantes pa
             JOIN usuarios u ON u.usuario_id = pa.usuario_id
             WHERE pa.projeto_id = ?
             ORDER BY u.nome'
        );
        $stmt->execute([$projetoId]);
        return $stmt->fetchAll();
    }

    public static function existe(int $projetoId, int $usuarioId): bool
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare('SELECT 1 FROM participantes WHERE projeto_id = ? AND usuario_id = ?');
        $stmt->execute([$projetoId, $usuarioId]);
        return $stmt->fetchColumn() !== false;
    }

    public static function adicionar(int $projetoId, int $usuarioId, ?string $funcao): void
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare('INSERT INTO participantes (projeto_id, usuario_id, funcao) VALUES (?, ?, ?)');
        $stmt->execute([$projetoId, $usuarioId, $funcao]);
    }

    public static function remover(int $projetoId, int $usuarioId): void
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare('DELETE FROM participantes WHERE projeto_id = ? AND usuario_id = ?');
        $stmt->execute([$projetoId, $usuarioId]);
    }
}
