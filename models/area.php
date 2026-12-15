<?php
class Area
{
    public static function todas(): array
    {
        $pdo = conectar();
        return $pdo->query('SELECT area_id, nome, descricao FROM areas ORDER BY nome')->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare('SELECT area_id, nome, descricao FROM areas WHERE area_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}
